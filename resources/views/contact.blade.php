<x-layout :title="site_copy('contact', 'browser_title')">
<x-cms-layout page="contact">
<x-slot:contact>
<section class="wrap blockspace business">
<x-cms-layout page="contact" group="contact">
<x-slot:details>
    <div><small>{{ site_copy('contact', 'contact_us') }}</small>
        <h1 class="page-title">{{ $business->business_name }}</h1>
        <h2>{{ site_copy('contact', 'service_area') }}</h2><p>{{ $business->areas ?? 'Kolkata and surrounding areas' }}</p>
        <p>{{ site_copy('contact', 'include_your_locality_or_copy_3') }}</p>
        @if($business->address)<p>{{ $business->address }}</p>@endif
        @if($business->hours)<p>{{ site_copy('contact', 'business_hours') }}  {{ $business->hours }}</p>@endif
        @if($business->email)<p><a href="mailto:{{ $business->email }}">{{ $business->email }}</a></p>@endif
        <x-contact-links :business="$business"/>
        @unless($business->phone || $business->email || $business->whatsapp)
        <p>{{ site_copy('contact', 'phone_and_email_details_copy_3') }}</p>
        @endunless
        <x-area-check/>
    </div>
</x-slot>
<x-slot:enquiry>
    <x-enquiry type="contact"/>
</x-slot>
</x-cms-layout>
</section>
</x-slot>
<x-slot:map>
@if($place = config('google.maps_place'))
    <section class="wrap blockspace">
        <iframe title="Repair Group location" loading="lazy" referrerpolicy="no-referrer" class="w-full border-0" height="360"
            src="https://maps.google.com/maps?q={{ rawurlencode($place) }}&amp;output=embed"></iframe>
    </section>
@endif
</x-slot>
</x-cms-layout>
</x-layout>
