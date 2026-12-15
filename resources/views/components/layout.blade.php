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
<div class="header-actions">
    @if($business->phone)
        <a class="header-call" href="tel:{{ preg_replace('/[^+0-9]/', '', $business->phone) }}" aria-label="{{ site_copy('shared', 'call_now') }} {{ $business->phone }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.5 3a2 2 0 0 1-.6 1.7L7.7 9.7a16 16 0 0 0 6.6 6.6l1.3-1.3a2 2 0 0 1 1.7-.6l3 .5a2 2 0 0 1 1.7 2Z"/></svg>
            <span>{{ $business->phone }}</span>
        </a>
    @else
        <a class="header-call" href="/contact" aria-label="{{ site_copy('shared', 'contact_us') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <span>{{ site_copy('shared', 'contact_us') }}</span>
        </a>
    @endif
    <a class="btn" href="/services">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
        {{ site_copy('shared', 'book_a_service') }}
    </a>
</div>
<button class="toggle" aria-label="{{ site_copy('shared', 'menu') }}" aria-controls="menu" aria-expanded="false">☰</button>
</div>
</header>
<main id="main">{{ $slot }}</main>
<footer class="site-footer">
    <div class="wrap footer-compact">
        <span>© {{ date('Y') }} {{ $business->business_name }} · {{ $business->areas ?? site_copy('shared', 'default_service_area') }}</span>
        <nav aria-label="Footer navigation">
            <a href="/services">{{ site_copy('shared', 'all_services') }}</a>
            <a href="/amc">{{ site_copy('shared', 'maintenance_plans') }}</a>
            <a href="/commercial">{{ site_copy('shared', 'commercial_hvac') }}</a>
            <a href="/about">{{ site_copy('shared', 'about_us') }}</a>
            <a href="/reviews">{{ site_copy('shared', 'customer_reviews') }}</a>
            <a href="/contact">{{ site_copy('shared', 'contact_us') }}</a>
            <x-contact-links :business="$business"/>
            <a href="{{ route('privacy-policy') }}">{{ site_copy('privacy_policy', 'title') }}</a>
            <a href="{{ route('terms-and-conditions') }}">{{ site_copy('terms_and_conditions', 'title') }}</a>
        @foreach($business->social_links ?? [] as $network=>$link)
            @if(is_string($link) && str_starts_with($link,'https://') && filter_var($link,FILTER_VALIDATE_URL))
                <a href="{{ $link }}" rel="noopener noreferrer">{{ $network }} ↗</a>
            @endif
        @endforeach
        </nav>
    </div>
</footer>
@unless(request()->is('book/*','confirmation'))
<div class="mobile-actions"><a href="/services">{{ site_copy('shared', 'book_a_service') }}</a>
@if($business->phone)<a href="tel:{{ preg_replace('/[^+0-9]/','',$business->phone) }}">{{ site_copy('shared', 'call_now') }}</a>@else<a href="/contact">{{ site_copy('shared', 'contact_us') }}</a>@endif
</div>
@endunless
</body></html>
