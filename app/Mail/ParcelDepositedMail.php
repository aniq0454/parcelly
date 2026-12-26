<?php

namespace App\Mail;

use App\Models\Parcel;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ParcelDepositedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Parcel $parcel,
        public string $plainOtp,
        public string $qrCodeUrl,
        public Carbon $expiresAt
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Parcelly Package is Ready for Pickup (' . $this->parcel->tracking_number . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.parcel_deposited',
        );
    }
}