<?php

namespace App\Services;

use App\Mail\RequestReceived;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class OwnerNotification
{
    public function send(string $kind, string $reference): void
    {
        try {
            $recipient = Setting::value('notification_email');
            if (! $recipient && app()->environment(['local', 'testing'])) {
                $recipient = 'owner@example.invalid';
            }
            if (! $recipient) {
                Log::warning('No notification recipient configured', compact('kind', 'reference'));

                return;
            }
            $mailer = app()->environment('local') ? 'log' : config('mail.default');
            Mail::mailer($mailer)->to($recipient)->send(new RequestReceived($kind, $reference));
        } catch (Throwable $exception) {
            Log::warning('Owner notification failed', ['kind' => $kind, 'reference' => $reference, 'exception' => $exception::class]);
        }
    }
}
