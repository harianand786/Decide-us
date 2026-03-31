<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InquiryThankYou extends Mailable
{
    use SerializesModels;

    public $inquiry;

    public function __construct($inquiry)
    {
        $this->inquiry = $inquiry;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Thank You for Your Inquiry — Decide-Us Photography',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.inquiry_thankyou',
        );
    }
}
