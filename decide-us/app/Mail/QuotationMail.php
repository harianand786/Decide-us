<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuotationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $quotation;
    public $pdfContent;

    public function __construct($quotation, string $pdfContent)
    {
        $this->quotation   = $quotation;
        $this->pdfContent  = $pdfContent;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Quotation from Decide-Us Photography — #' . $this->quotation->id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.quotation_email',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(fn() => $this->pdfContent, 'Quotation-' . $this->quotation->id . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
