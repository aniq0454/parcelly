<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Compartment;
use App\Models\LockerStation;
use App\Models\Parcel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * UC-8: Create a new locker station.
     */
    public function storeStation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'station_name' => 'required|string|max:150|unique:locker_stations,station_name',
            'location_description' => 'nullable|string|max:255',
            'total_compartments' => 'required|integer|min:1|max:200',
            'status' => 'sometimes|in:active,inactive,maintenance',
        ]);

        $station = LockerStation::create([
            'station_name' => $validated['station_name'],
            'location_description' => $validated['location_description'] ?? null,
            'total_compartments' => $validated['total_compartments'],
            'status' => $validated['status'] ?? 'active',
        ]);

        return response()->json([
            'message' => 'Locker station created successfully.',
            'data' => $station,
        ], 201);
    }

    /**
     * UC-8: Delete a locker station and its compartments.
     */
    public function destroyStation(LockerStation $station): JsonResponse
    {
        // Delete compartments first to avoid foreign key constraint errors
        $station->compartments()->delete();
        $station->delete();

        return response()->json([
            'message' => 'Locker station deleted successfully.',
        ]);
    }

    /**
     * UC-8: Update a compartment's availability status (e.g., set to maintenance or vacant).
     */
    public function updateCompartmentStatus(Request $request, Compartment $compartment): JsonResponse
    {
        $validated = $request->validate([
            'availability_status' => 'required|in:vacant,occupied,maintenance',
        ]);

        $compartment->update([
            'availability_status' => $validated['availability_status'],
        ]);

        return response()->json([
            'message' => 'Compartment status updated successfully.',
            'data' => $compartment->fresh('station:id,station_name'),
        ]);
    }

    /**
     * UC-10: Utilization & parcel analytics for the admin dashboard.
     */
    public function analytics(): JsonResponse
    {
        $totalCompartments = Compartment::count();
        $vacantCompartments = Compartment::where('availability_status', 'vacant')->count();
        $occupiedCompartments = Compartment::where('availability_status', 'occupied')->count();
        $maintenanceCompartments = Compartment::where('availability_status', 'maintenance')->count();

        $utilizationRate = $totalCompartments > 0
            ? round(($occupiedCompartments / $totalCompartments) * 100, 2)
            : 0;

        $overdueCount = Parcel::where('delivery_status', 'ready_for_pickup')
            ->whereDoesntHave('pickupTokens', function ($query) {
                $query->where('is_used', false)
                      ->where('expires_at', '>', now());
            })
            ->count();

        $stations = LockerStation::withCount([
            'compartments as total_compartments_count',
            'compartments as vacant_count' => fn ($q) => $q->where('availability_status', 'vacant'),
            'compartments as occupied_count' => fn ($q) => $q->where('availability_status', 'occupied'),
            'compartments as maintenance_count' => fn ($q) => $q->where('availability_status', 'maintenance'),
        ])->get()->map(function ($station) {
            $station->utilization_rate = $station->total_compartments_count > 0
                ? round(($station->occupied_count / $station->total_compartments_count) * 100, 2)
                : 0;
            return $station;
        });

        return response()->json([
            'data' => [
                'compartments' => [
                    'total' => $totalCompartments,
                    'vacant' => $vacantCompartments,
                    'occupied' => $occupiedCompartments,
                    'maintenance' => $maintenanceCompartments,
                    'utilization_rate_percent' => $utilizationRate,
                ],
                'parcels' => [
                    'total' => Parcel::count(),
                    'ready_for_pickup' => Parcel::where('delivery_status', 'ready_for_pickup')->count(),
                    'collected' => Parcel::where('delivery_status', 'collected')->count(),
                    'in_vault' => Parcel::where('delivery_status', 'in_vault')->count(),
                    'overdue' => $overdueCount,
                ],
                'stations' => $stations,
            ],
        ]);
    }
}