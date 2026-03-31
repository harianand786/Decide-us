<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminInquiryReply extends Mailable
{
    use Queueable, SerializesModels;

    public $inquiry;
    public $replySubject;
    public $replyMessage;

    public function __construct($inquiry, string $replySubject, string $replyMessage)
    {
        $this->inquiry      = $inquiry;
        $this->replySubject = $replySubject;
        $this->replyMessage = $replyMessage;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->replySubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin_inquiry_reply',
        );
    }
}
