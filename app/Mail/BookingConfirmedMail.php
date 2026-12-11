<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Booking $booking
    ) {
        $this->booking->loadMissing('court.venue');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'E-Receipt & E-Ticket - '.$this->booking->booking_code.' | Jebreet',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-confirmed',
            with: ['mode' => 'receipt'],
        );
    }
}
