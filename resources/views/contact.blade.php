<x-layout title="Contact us">
<section class="wrap blockspace business">
    <div><small>CONTACT US</small>
        <h1 class="page-title">{{ $business->business_name }}</h1>
        <h2>Service area</h2><p>{{ $business->areas ?? 'Kolkata and surrounding areas' }}</p>
        <p>Include your locality or PIN code so the team can check coverage.</p>
        @if($business->address)<p>{{ $business->address }}</p>@endif
        @if($business->hours)<p>Business hours · {{ $business->hours }}</p>@endif
        @if($business->email)<p><a href="mailto:{{ $business->email }}">{{ $business->email }}</a></p>@endif
        <x-contact-links :business="$business"/>
        @unless($business->phone || $business->email || $business->whatsapp)
        <p>Phone and email details are pending business approval.</p>
        @endunless
    </div>
    <x-enquiry type="contact"/>
</section>
</x-layout>
