<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingAcknowledgementMail extends Mailable
{
    use Queueable, SerializesModels;

    public Booking $booking;
    public int $holdMinutes;
    public string $paymentUrl;

    public function __construct(Booking $booking, int $holdMinutes = 30)
    {
        $this->booking = $booking;
        $this->holdMinutes = $holdMinutes;
        $this->paymentUrl = route('booking.payment', ['reference' => $booking->booking_reference]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Reservation Request Received — {$this->booking->booking_reference} | Raag-E-Ishq",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking_acknowledgement',
        );
    }
}
