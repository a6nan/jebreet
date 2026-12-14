<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingRefundMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Booking $booking
    ) {
        $this->booking->loadMissing('court.venue');
    }

    public function envelope(): Envelope
    {
        $subject = $this->booking->refund_status === 'completed'
            ? 'Refund Selesai - '.$this->booking->booking_code.' | Jebreet'
            : 'Pembaruan Pengajuan Refund - '.$this->booking->booking_code.' | Jebreet';

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-refund',
        );
    }
}
