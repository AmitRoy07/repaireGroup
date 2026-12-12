<x-layout :title="site_copy('confirmation', 'browser_title')">
<section class="wrap blockspace">
<small>{{ $booking->reference }}</small>
<h1 class="page-title">{{ app()->isProduction() ? site_copy('confirmation', 'request_received') : site_copy('confirmation', 'test_request_received') }}</h1>
<strong>{{ $booking->service_name }}</strong>
<p>{{ $booking->date }} · {{ $booking->slot }}</p>
<p>{{ site_copy('confirmation', 'confirmation_note') }}  @if(app()->isProduction()){{ site_copy('confirmation', 'followup_note') }} @else {{ site_copy('confirmation', 'preview_note') }} @endif</p>
<a href="/" class="btn">{{ site_copy('confirmation', 'return_home') }}</a> <a href="/contact">{{ site_copy('confirmation', 'contact_us') }}</a>
</section>
</x-layout>
