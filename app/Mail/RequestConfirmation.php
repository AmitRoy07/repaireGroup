<?php

namespace App\Mail;

use App\Services\SiteContent;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class RequestConfirmation extends Mailable
{
    public function __construct(public string $kind, public string $reference) {}

    public function envelope(): Envelope
    {
        $subject = app(SiteContent::class)->emailCopy('customer_email', 'subject', $this->kind, $this->reference);

        return new Envelope(subject: str_replace(["\r", "\n"], ' ', $subject));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.confirmation-html', text: 'emails.confirmation');
    }
}
