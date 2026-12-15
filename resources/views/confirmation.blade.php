<x-layout :title="site_copy('confirmation', 'browser_title')">
<x-cms-layout page="confirmation">
<x-slot:confirmation>
    <section class="wrap blockspace">
        <div class="outcome">
            <span class="outcome-mark" aria-hidden="true">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
            </span>
            <h1 class="page-title">{{ app()->isProduction() ? site_copy('confirmation', 'request_received') : site_copy('confirmation', 'test_request_received') }}</h1>
            <p>{{ app()->isProduction() ? site_copy('confirmation', 'followup_note') : site_copy('confirmation', 'preview_note') }}</p>
            <dl class="outcome-details">
                <div><dt>Booking reference</dt><dd>{{ $booking->reference }}</dd></div>
                <div><dt>Service</dt><dd>{{ $booking->service_name }}</dd></div>
                <div><dt>Requested visit</dt><dd>{{ $booking->date }} · {{ $booking->slot }}</dd></div>
            </dl>
            <p>{{ site_copy('confirmation', 'confirmation_note') }}</p>
            <div class="outcome-actions">
                <a href="/" class="btn">{{ site_copy('confirmation', 'return_home') }}</a>
                <a href="/contact">{{ site_copy('confirmation', 'contact_us') }}</a>
            </div>
        </div>
    </section>
</x-slot>
</x-cms-layout>
</x-layout>
