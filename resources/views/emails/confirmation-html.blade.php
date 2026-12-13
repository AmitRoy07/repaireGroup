<x-email-layout heading="Thank you for contacting us" :$reference>
    <p>We received your {{ $kind }} request. Keep the reference below if you need to follow up.</p>
    @if($kind === 'booking')
        <p>Our team will contact you to confirm availability and the visit time.</p>
    @endif
</x-email-layout>
