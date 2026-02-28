<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservationConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Reservation $reservation)
    {
        $this->reservation->load(['user', 'vehicle', 'pickupLocation', 'returnLocation', 'insurancePlans']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '✅ Your BabiAuto Reservation is Confirmed! (#' . $this->reservation->id . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reservation-confirmed',
        );
    }
}
