<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class RequestReceived extends Mailable
{
    public function __construct(public string $kind, public string $reference) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Repair Group — new {$this->kind} {$this->reference}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.received-html', text: 'emails.received');
    }
}
