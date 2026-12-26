<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Parcel Ready for Pickup</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 20px;">
    <h2 style="color: #0f172a;">Your Parcel is Ready for Pickup!</h2>
    <p>Hi {{ $parcel->recipient->name ?? 'Student' }},</p>
    <p>Your parcel has been deposited into a Parcelly smart locker on campus.</p>

    <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
        <tr>
            <td style="padding: 8px; border: 1px solid #e5e7eb;"><strong>Tracking Number</strong></td>
            <td style="padding: 8px; border: 1px solid #e5e7eb;">{{ $parcel->tracking_number }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #e5e7eb;"><strong>Locker Station</strong></td>
            <td style="padding: 8px; border: 1px solid #e5e7eb;">{{ $parcel->compartment->station->station_name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #e5e7eb;"><strong>Compartment</strong></td>
            <td style="padding: 8px; border: 1px solid #e5e7eb;">{{ $parcel->compartment->compartment_number ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #e5e7eb;"><strong>6-Digit Pickup OTP</strong></td>
            <td style="padding: 8px; border: 1px solid #e5e7eb; font-size: 20px; font-weight: bold; letter-spacing: 3px;">{{ $plainOtp }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #e5e7eb;"><strong>Pickup Deadline</strong></td>
            <td style="padding: 8px; border: 1px solid #e5e7eb;">{{ $expiresAt->format('d M Y, h:i A') }}</td>
        </tr>
    </table>

    <p style="text-align: center; margin: 24px 0;">
        <strong>QR Code Pickup Link:</strong><br>
        <a href="{{ $qrCodeUrl }}">{{ $qrCodeUrl }}</a>
    </p>

    <p>Please collect your parcel before the deadline to avoid it being moved to the central mailroom vault.</p>
    <p>— <strong>Parcelly UiTM Smart Locker System</strong></p>
</body>
</html>