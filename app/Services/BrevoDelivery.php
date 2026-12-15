<?php

namespace App\Services;

use App\Mail\RequestConfirmation;
use App\Mail\RequestReceived;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class BrevoDelivery
{
    public function send(string $recipient, RequestReceived|RequestConfirmation $message): void
    {
        $key = config('mail.brevo_api_key');
        $sender = config('mail.from.address');

        if (! $key || ! filter_var($sender, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Brevo sender or API key is missing.');
        }

        $isOwnerMessage = $message instanceof RequestReceived;
        $textView = $isOwnerMessage ? 'emails.received' : 'emails.confirmation';
        $htmlView = $isOwnerMessage ? 'emails.received-html' : 'emails.confirmation-html';
        $data = ['kind' => $message->kind, 'reference' => $message->reference];
        $response = Http::withHeaders(['api-key' => $key])
            ->acceptJson()
            ->timeout(8)
            ->post('https://api.brevo.com/v3/smtp/email', [
                'sender' => ['email' => $sender, 'name' => config('mail.from.name')],
                'to' => [['email' => $recipient]],
                'subject' => $message->envelope()->subject,
                'htmlContent' => view($htmlView, $data)->render(),
                'textContent' => view($textView, $data)->render(),
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Brevo rejected the email request.');
        }
    }
}
