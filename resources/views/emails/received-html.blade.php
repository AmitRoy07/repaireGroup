@php($content = app(\App\Services\SiteContent::class))
<x-email-layout template="owner_email" :heading="$content->emailCopy('owner_email', 'heading', $kind, $reference)" :$reference :$kind>
    <p style="white-space:pre-line;">{{ $content->emailCopy('owner_email', 'body', $kind, $reference) }}</p>
    <p><a href="{{ url('/admin') }}" style="color:#1056c7;">{{ $content->emailCopy('owner_email', 'action_label', $kind, $reference) }}</a></p>
</x-email-layout>
