@php($content = app(\App\Services\SiteContent::class))
<x-email-layout template="customer_email" :heading="$content->emailCopy('customer_email', 'heading', $kind, $reference)" :$reference :$kind>
    <p style="white-space:pre-line;">{{ $content->emailCopy('customer_email', 'body', $kind, $reference) }}</p>
    @if($kind === 'booking')
        <p>{{ $content->emailCopy('customer_email', 'booking_note', $kind, $reference) }}</p>
    @endif
</x-email-layout>
