@props(['title' => null, 'noindex' => false])
<!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
@php
    $category = request()->route('category');
    $meta = app(\App\Services\SiteContent::class)->metadata(request(), $business, $title ?? null);
    $description = $meta['description'];
@endphp
<title>{{ $meta['title'] }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $meta['canonical'] }}">
<meta property="og:title" content="{{ $meta['title'] }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $meta['canonical'] }}">
<meta property="og:type" content="website">
<meta name="twitter:card" content="summary_large_image">
<meta property="og:image" content="{{ $meta['image'] }}">
@if($noindex || ! $meta['indexable'])
<meta name="robots" content="noindex,nofollow">
@endif
@if($category instanceof \App\Models\Category)
<script type="application/ld+json">{!! Illuminate\Support\Js::encode(['@'.'context'=>'https://schema.org','@type'=>'Service','name'=>$category->name,'description'=>$description,'areaServed'=>$business->areas ?? 'Kolkata']) !!}</script>
@elseif(request()->is('/') && $business->address && $business->phone)
<script type="application/ld+json">{!! Illuminate\Support\Js::encode(['@'.'context'=>'https://schema.org','@type'=>'LocalBusiness','name'=>$business->business_name,'address'=>$business->address,'telephone'=>$business->phone,'url'=>url('/')]) !!}</script>
@endif
@vite(['resources/css/app.css','resources/scss/app.scss','resources/js/app.js'])
@if(request()->is('/') && config('google.search_console_verification'))
    <meta name="google-site-verification" content="{{ config('google.search_console_verification') }}">
@endif
@if(preg_match('/^G-[A-Z0-9]+$/D', (string) config('google.analytics_id')) && ! request()->is('book/*', 'confirmation'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('google.analytics_id') }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', @js(config('google.analytics_id')), { page_location: location.origin + location.pathname });
    </script>
@endif
</head>
<body>
<div class="load-notice" data-load-notice role="status" hidden>
    <span class="load-spinner" aria-hidden="true"></span><span data-load-label></span>
</div>
<a class="sr-only focus:not-sr-only" href="#main">{{ site_copy('shared', 'skip_to_content') }}</a>
<div class="strip" data-header-top><div class="wrap flex justify-between">
<span class="flex items-center gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22S4 14 4 9a8 8 0 0 1 16 0q0 5-8 13Z"/><circle cx="12" cy="9" r="3"/></svg>{{ $business->areas ?? site_copy('shared', 'default_service_area') }}</span>
@if($business->phone)<a href="tel:{{ preg_replace('/[^+0-9]/','',$business->phone) }}">{{ site_copy('shared', 'call_now') }}</a>@elseif(!app()->isProduction())<span>{{ site_copy('shared', 'local_preview') }}</span>@endif</div></div>
<header class="sticky-site-header" data-sticky-header>
<div class="site-header wrap flex items-center justify-between">
<a class="logo" href="/">
@if($business->logo)<img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk'))->url($business->logo) }}" alt="{{ $business->business_name }}" height="44" style="max-height:44px;max-width:120px">@else
<span class="logo__monogram" aria-hidden="true"><b>R</b><b>G</b></span>
<span class="logo__copy">{{ $business->business_name }}<small>{{ site_copy('shared', 'brand_services') }}</small></span>
@endif
</a>
<nav id="menu" aria-label="{{ site_copy('shared', 'main') }}">
    <a href="/" @if(request()->is('/')) aria-current="page" @endif>{{ site_copy('services', 'home') }}</a>
    <a href="/services" @if(request()->is('services', 'services/*')) aria-current="page" @endif>{{ site_copy('shared', 'services') }}</a>
    <a href="/amc" @if(request()->is('amc')) aria-current="page" @endif>{{ site_copy('shared', 'amc') }}</a>
    <a href="/about" @if(request()->is('about')) aria-current="page" @endif>{{ site_copy('shared', 'about_us') }}</a>
    <a href="/reviews" @if(request()->is('reviews')) aria-current="page" @endif>{{ site_copy('shared', 'customer_reviews') }}</a>
    <a href="/contact" @if(request()->is('contact')) aria-current="page" @endif>{{ site_copy('shared', 'contact') }}</a>
</nav>
@if($business->phone)
    <a class="header-call" href="tel:{{ preg_replace('/[^+0-9]/', '', $business->phone) }}">{{ $business->phone }}</a>
@endif
<a class="btn" href="/services">{{ site_copy('shared', 'book_a_service') }}</a>
<button class="toggle" aria-label="{{ site_copy('shared', 'menu') }}" aria-controls="menu" aria-expanded="false">☰</button>
</div>
</header>
<main id="main">{{ $slot }}</main>
<footer class="site-footer">
    <div class="wrap footer-grid">
        <div class="footer-brand">
            <a class="footer-brand__name" href="/">{{ $business->business_name }}</a>
            <p>{{ $business->areas ?? 'Kolkata and surrounding areas' }}</p>
            <a class="footer-book" href="/services">{{ site_copy('shared', 'book_a_service') }}</a>
        </div>
        <nav class="footer-links" aria-label="{{ site_copy('shared', 'services') }}">
            <h2>{{ site_copy('shared', 'services') }}</h2>
            <a href="/services">{{ site_copy('shared', 'all_services') }}</a><a href="/amc">{{ site_copy('shared', 'maintenance_plans') }}</a><a href="/commercial">{{ site_copy('shared', 'commercial_hvac') }}</a>
        </nav>
        <nav class="footer-links" aria-label="{{ site_copy('shared', 'about_us') }}">
            <h2>{{ site_copy('shared', 'about_us') }}</h2>
            <a href="/about">{{ site_copy('shared', 'about_us') }}</a><a href="/reviews">{{ site_copy('shared', 'customer_reviews') }}</a><a href="/contact">{{ site_copy('shared', 'contact_us') }}</a><x-contact-links :business="$business"/>
        @foreach($business->social_links ?? [] as $network=>$link)
            @if(is_string($link) && str_starts_with($link,'https://') && filter_var($link,FILTER_VALIDATE_URL))
                <a href="{{ $link }}" rel="noopener noreferrer">{{ $network }} ↗</a>
            @endif
        @endforeach
        </nav>
    </div>
    <div class="wrap footer-bottom">
        <span>© {{ date('Y') }} {{ $business->business_name }}</span>
        <nav aria-label="Legal information"><a href="{{ route('privacy-policy') }}">{{ site_copy('privacy_policy', 'title') }}</a><a href="{{ route('terms-and-conditions') }}">{{ site_copy('terms_and_conditions', 'title') }}</a></nav>
    </div>
</footer>
@unless(request()->is('book/*','confirmation'))
<div class="mobile-actions"><a href="/services">{{ site_copy('shared', 'book_a_service') }}</a>
@if($business->phone)<a href="tel:{{ preg_replace('/[^+0-9]/','',$business->phone) }}">{{ site_copy('shared', 'call_now') }}</a>@else<a href="/contact">{{ site_copy('shared', 'contact_us') }}</a>@endif
</div>
@endunless
</body></html>
