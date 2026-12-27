<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\ParcelDepositedMail;
use App\Models\Compartment;
use App\Models\Parcel;
use App\Models\PickupToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ParcelController extends Controller
{
/**
     * List parcels (recipients only see their own; staff/admin/courier see all).
     */
    public function index(Request $request): JsonResponse
    {
        $query = Parcel::with([
            'recipient:id,name,email,student_staff_id',
            'courier:id,name,email',
            'compartment.station:id,station_name',
        ])->latest();

        if ($request->user()->role === 'recipient') {
            $query->where('recipient_id', $request->user()->id);
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }
    /**
     * Courier drops off a parcel into a vacant compartment, generates a 6-digit OTP + QR code, and notifies the recipient.
     */
    public function deposit(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tracking_number' => 'required|string|unique:parcels,tracking_number',
            'courier_company' => 'nullable|string|max:100',
            'recipient_id' => 'required|exists:users,id',
            'courier_id' => 'nullable|exists:users,id',
            'station_id' => 'nullable|exists:locker_stations,id',
            'compartment_id' => 'nullable|exists:compartments,id',
            'size_category' => 'required|in:small,medium,large',
        ]);

        $courierId = $validated['courier_id'] ?? $request->user()->id;

        return DB::transaction(function () use ($validated, $courierId) {
            // If a specific compartment_id was entered, use it; otherwise auto-assign
            if (!empty($validated['compartment_id'])) {
                $compartment = Compartment::where('id', $validated['compartment_id'])
                    ->where('availability_status', 'vacant')
                    ->lockForUpdate()
                    ->first();
            } else {
                $query = Compartment::where('size_category', $validated['size_category'])
                    ->where('availability_status', 'vacant');

                if (!empty($validated['station_id'])) {
                    $query->where('station_id', $validated['station_id']);
                }

                $compartment = $query->lockForUpdate()->first();
            }

            if (!$compartment) {
                return response()->json([
                    'message' => 'No vacant ' . $validated['size_category'] . ' compartment available.',
                ], 422);
            }

            $compartment->update(['availability_status' => 'occupied']);

            $parcel = Parcel::create([
                'tracking_number' => $validated['tracking_number'],
                'courier_company' => $validated['courier_company'] ?? null,
                'recipient_id' => $validated['recipient_id'],
                'courier_id' => $courierId,
                'compartment_id' => $compartment->id,
                'delivery_status' => 'ready_for_pickup',
                'deposited_at' => now(),
            ]);

            $plainOtp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $expiresAt = now()->addHours(48);

            // Generate local SVG QR code containing parcel_id and OTP
            $qrPayload = json_encode([
                'parcel_id' => $parcel->id,
                'tracking_number' => $parcel->tracking_number,
                'otp' => $plainOtp,
            ]);
            $qrFileName = 'qrcodes/parcel_' . $parcel->id . '_' . time() . '.svg';
            $qrSvg = QrCode::format('svg')->size(250)->generate($qrPayload);
            Storage::disk('public')->put($qrFileName, $qrSvg);
            $qrCodeUrl = asset('storage/' . $qrFileName);

            PickupToken::create([
                'parcel_id' => $parcel->id,
                'passcode_hash' => Hash::make($plainOtp),
                'qr_code_url' => $qrCodeUrl,
                'expires_at' => $expiresAt,
                'is_used' => false,
                'is_delegated' => false,
            ]);

            // Load relationships and send notification email to recipient
            $parcel->load(['recipient', 'compartment.station']);
            if ($parcel->recipient && $parcel->recipient->email) {
                Mail::to($parcel->recipient->email)->send(
                    new ParcelDepositedMail($parcel, $plainOtp, $qrCodeUrl, $expiresAt)
                );
            }

            // Send OTP details (text) + QR code SVG (file) via Telegram
            if ($parcel->recipient && $parcel->recipient->telegram_chat_id) {
                $botToken = env('TELEGRAM_BOT_TOKEN');
                $chatId = $parcel->recipient->telegram_chat_id;
                $stationName = $parcel->compartment?->station?->station_name ?? 'Locker Station';
                $compartmentCode = $parcel->compartment?->compartment_number ?? ('#' . $parcel->compartment_id);

                $message = "📦 *Parcel Arrived at Parcelly!*\n\n"
                    . "Tracking: `{$parcel->tracking_number}`\n"
                    . "Parcel ID: `{$parcel->id}`\n"
                    . "Locker: *{$stationName}* ({$compartmentCode})\n"
                    . "6-Digit OTP: `{$plainOtp}`\n"
                    . "Expires: {$expiresAt->format('d M Y, h:i A')}\n\n"
                    . "Enter your Parcel ID and OTP at the Locker Terminal to unlock.";

                try {
                    // 1. Send the text message with OTP & details
                    Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                        'chat_id' => $chatId,
                        'text' => $message,
                        'parse_mode' => 'Markdown',
                    ]);

                    // 2. Send the SVG QR code as a downloadable file
                    Http::attach(
                        'document',
                        Storage::disk('public')->get($qrFileName),
                        basename($qrFileName)
                    )->post("https://api.telegram.org/bot{$botToken}/sendDocument", [
                        'chat_id' => $chatId,
                        'caption' => "QR Code for Parcel #{$parcel->id}",
                    ]);
                } catch (\Throwable $e) {
                    // Don't fail the parcel deposit if Telegram is unreachable
                    report($e);
                }
            }

            return response()->json([
                'message' => 'Parcel deposited successfully. QR code generated and notifications sent.',
                'data' => [
                    'parcel' => $parcel,
                    'pickup_otp' => $plainOtp, // Returned once here for testing
                    'qr_code_url' => $qrCodeUrl,
                    'expires_at' => $expiresAt->toDateTimeString(),
                ],
            ], 201);
        });
    }

    /**
     * Recipient collects a parcel using the 6-digit OTP.
     */
    public function collect(Request $request, Parcel $parcel): JsonResponse
    {
        $validated = $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        if ($parcel->delivery_status === 'collected') {
            return response()->json([
                'message' => 'This parcel has already been collected.',
            ], 422);
        }

        /** @var PickupToken|null $token */
        $token = $parcel->pickupTokens()
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$token || !Hash::check($validated['otp'], $token->passcode_hash)) {
            return response()->json([
                'message' => 'Invalid or expired pickup OTP.',
            ], 422);
        }

        DB::transaction(function () use ($parcel, $token) {
            $token->update(['is_used' => true]);

            $parcel->update([
                'delivery_status' => 'collected',
                'collected_at' => now(),
            ]);

            if ($parcel->compartment) {
                $parcel->compartment->update(['availability_status' => 'vacant']);
            }
        });

        return response()->json([
            'message' => 'Parcel collected successfully. Compartment is now vacant.',
            'data' => $parcel->fresh(['compartment.station']),
        ]);
    }

    /**
     * UC-6: Recipient requests a 24-hour pickup deadline extension.
     */
    public function extend(Request $request, Parcel $parcel): JsonResponse
    {
        if ($parcel->recipient_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Forbidden: you can only extend your own parcels.',
            ], 403);
        }

        if ($parcel->delivery_status !== 'ready_for_pickup') {
            return response()->json([
                'message' => 'Only parcels ready for pickup can be extended.',
            ], 422);
        }

        /** @var PickupToken|null $token */
        $token = $parcel->pickupTokens()
            ->where('is_used', false)
            ->latest()
            ->first();

        if (!$token) {
            return response()->json([
                'message' => 'No active pickup token found for this parcel.',
            ], 422);
        }

        $newExpiry = $token->expires_at->copy()->addHours(24);
        $token->update(['expires_at' => $newExpiry]);

        return response()->json([
            'message' => 'Pickup deadline extended by 24 hours.',
            'data' => [
                'parcel_id' => $parcel->id,
                'tracking_number' => $parcel->tracking_number,
                'new_expires_at' => $newExpiry->toDateTimeString(),
            ],
        ]);
    }

    /**
     * UC-7: Recipient generates a temporary delegated proxy OTP + QR code for a friend.
     */
    public function delegate(Request $request, Parcel $parcel): JsonResponse
    {
        if ($parcel->recipient_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Forbidden: you can only delegate your own parcels.',
            ], 403);
        }

        if ($parcel->delivery_status !== 'ready_for_pickup') {
            return response()->json([
                'message' => 'Only parcels ready for pickup can be delegated.',
            ], 422);
        }

        $plainOtp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addHours(24);

        $qrPayload = json_encode([
            'parcel_id' => $parcel->id,
            'tracking_number' => $parcel->tracking_number,
            'otp' => $plainOtp,
            'delegated' => true,
        ]);
        $qrFileName = 'qrcodes/parcel_' . $parcel->id . '_delegated_' . time() . '.svg';
        $qrSvg = QrCode::format('svg')->size(250)->generate($qrPayload);
        Storage::disk('public')->put($qrFileName, $qrSvg);
        $qrCodeUrl = asset('storage/' . $qrFileName);

        PickupToken::create([
            'parcel_id' => $parcel->id,
            'passcode_hash' => Hash::make($plainOtp),
            'qr_code_url' => $qrCodeUrl,
            'expires_at' => $expiresAt,
            'is_used' => false,
            'is_delegated' => true,
        ]);

        return response()->json([
            'message' => 'Delegated pickup code generated successfully.',
            'data' => [
                'parcel_id' => $parcel->id,
                'tracking_number' => $parcel->tracking_number,
                'delegated_otp' => $plainOtp,
                'qr_code_url' => $qrCodeUrl,
                'is_delegated' => true,
                'expires_at' => $expiresAt->toDateTimeString(),
            ],
        ], 201);
    }

    /**
     * UC-9: Admin or mailroom staff lists parcels whose pickup window has expired.
     */
    public function overdue(): JsonResponse
    {
        $overdueParcels = Parcel::with(['recipient:id,name,email,student_staff_id', 'compartment.station:id,station_name'])
            ->where('delivery_status', 'ready_for_pickup')
            ->whereDoesntHave('pickupTokens', function ($query) {
                $query->where('is_used', false)
                      ->where('expires_at', '>', now());
            })
            ->get();

        return response()->json([
            'count' => $overdueParcels->count(),
            'data' => $overdueParcels,
        ]);
    }

    /**
     * UC-9: Admin or mailroom staff transfers an overdue parcel to the central mailroom vault and frees the locker.
     */
    public function moveToVault(Parcel $parcel): JsonResponse
    {
        if ($parcel->delivery_status === 'collected') {
            return response()->json([
                'message' => 'Cannot move an already collected parcel to the vault.',
            ], 422);
        }

        if ($parcel->delivery_status === 'in_vault') {
            return response()->json([
                'message' => 'This parcel is already in the mailroom vault.',
            ], 422);
        }

        DB::transaction(function () use ($parcel) {
            if ($parcel->compartment) {
                $parcel->compartment->update(['availability_status' => 'vacant']);
            }

            $parcel->update([
                'delivery_status' => 'in_vault',
                'compartment_id' => null,
            ]);
        });

        return response()->json([
            'message' => 'Parcel moved to central mailroom vault. Compartment is now vacant.',
            'data' => $parcel->fresh(['recipient:id,name,email,student_staff_id']),
        ]);
    }
    /**
     * List all vacant compartments with their station name for the courier dropdown.
     */
    public function vacantCompartments(): JsonResponse
    {
        $compartments = Compartment::with('station:id,station_name')
            ->where('availability_status', 'vacant')
            ->orderBy('station_id')
            ->orderBy('id')
            ->get(['id', 'station_id', 'compartment_number', 'size_category']);

        return response()->json([
            'data' => $compartments,
        ]);
    }
}