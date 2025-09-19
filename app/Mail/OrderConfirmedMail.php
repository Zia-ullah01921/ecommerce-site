<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    // Constructor me order pass karo
    public function __construct($order)
    {
        $this->order = $order;
    }

    // Email subject
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Order is Confirmed!',
        );
    }

    // Email content / Blade template
    public function content(): Content
    {
        return new Content(
            view: 'emails.order-confirmed', // ye Blade template ka path
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
