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
    $siteContent = app(\App\Services\SiteContent::class);
    $shared = $siteContent->pages()->get('shared')?->copy ?? [];
    $bookingPath = $siteContent->localLink($shared['booking_destination'] ?? null) ?? '/services';
    $contactPath = $siteContent->localLink($shared['contact_destination'] ?? null) ?? '/contact';
    $headerBackground = preg_match('/^#[a-f0-9]{6}$/iD', $shared['header_background'] ?? '') ? $shared['header_background'] : null;
    $footerBackground = preg_match('/^#[a-f0-9]{6}$/iD', $shared['footer_background'] ?? '') ? $shared['footer_background'] : null;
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
<header @class(['sticky-site-header', 'site-header--static' => ($shared['header_style'] ?? '') === 'static']) @if($headerBackground) style="background:{{ $headerBackground }}; --paper:{{ $headerBackground }}" @endif data-sticky-header>
@if(empty($shared['hide_header_information']))
    @php
        $rating = \App\Models\Testimonial::whereActive(true)->whereBetween('rating', [1, 5])
            ->selectRaw('AVG(rating) as average, COUNT(*) as total')->first();
    @endphp
    <div class="header-information">
        <div class="header-information__inner wrap">
            <div class="header-information__items">
                <span><x-site-icon name="location"/> {{ $business->areas ?: site_copy('shared', 'default_service_area') }}</span>
                @if(filled(site_copy('shared', 'topbar_support_label')))
                    <span><x-site-icon name="support"/> {{ site_copy('shared', 'topbar_support_label') }}</span>
                @endif
                @if(filled(site_copy('shared', 'topbar_technician_label')))
                    <span><x-site-icon name="verified"/> {{ site_copy('shared', 'topbar_technician_label') }}</span>
                @endif
            </div>
            @if($rating && $rating->total > 0)
                <a class="header-information__rating" href="/reviews">
                    <strong>{{ site_copy('shared', 'topbar_rating_label') }} {{ number_format((float) $rating->average, 1) }}</strong>
                    <x-site-icon name="star"/>
                    <span>({{ $rating->total }} {{ site_copy('shared', 'topbar_reviews_label') }})</span>
                </a>
            @endif
        </div>
    </div>
@endif
<div class="site-header wrap flex items-center justify-between">
<a class="logo" href="/">
@if($business->logo)<img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk'))->url($business->logo) }}" alt="{{ $business->business_name }}" height="44" style="max-height:44px;max-width:120px">@else
<span class="logo__monogram" aria-hidden="true"><b>R</b><b>G</b></span>
<span class="logo__copy">{{ $business->business_name }}<small>{{ site_copy('shared', 'brand_services') }}</small></span>
@endif
</a>
@if(($shared['header_action_position'] ?? null) === 'before_menu')
    <x-header-actions :$business :$shared :$bookingPath :$contactPath/>
@endif
<nav id="menu" @class(['site-nav--custom' => ! empty($shared['header_custom'])]) aria-label="{{ site_copy('shared', 'main') }}">
    @foreach($siteContent->navigation('header') as $item)
        @php($path = ltrim(parse_url($item['url'], PHP_URL_PATH) ?? '', '/') ?: '/')
        <a href="{{ $item['url'] }}" @if(request()->is($path) || ($path === 'services' && request()->is('services/*'))) aria-current="page" @endif>{{ $item['label'] }}</a>
    @endforeach
</nav>
@if(($shared['header_action_position'] ?? null) !== 'before_menu')
    <x-header-actions :$business :$shared :$bookingPath :$contactPath/>
@endif
<button class="toggle" aria-label="{{ site_copy('shared', 'menu') }}" aria-controls="menu" aria-expanded="false">☰</button>
</div>
</header>
<main id="main">{{ $slot }}</main>
<footer class="site-footer" @if($footerBackground) style="background:{{ $footerBackground }}" @endif>
    <div @class(['wrap footer-compact', 'footer-compact--stacked' => ($shared['footer_layout'] ?? null) === 'stacked'])>
        <span>© {{ date('Y') }} {{ $business->business_name }} · {{ $business->areas ?? site_copy('shared', 'default_service_area') }}</span>
        <nav aria-label="Footer navigation">
            @foreach($siteContent->navigation('footer') as $item)
                <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
            @endforeach
            @if(empty($shared['hide_footer_contacts']))
                <x-contact-links :business="$business"/>
            @endif
        @foreach(empty($shared['hide_footer_social']) ? ($business->social_links ?? []) : [] as $network=>$link)
            @if(is_string($link) && str_starts_with($link,'https://') && filter_var($link,FILTER_VALIDATE_URL))
                <a href="{{ $link }}" rel="noopener noreferrer">{{ $network }} ↗</a>
            @endif
        @endforeach
        </nav>
    </div>
</footer>
@unless(request()->is('book/*','confirmation'))
<div class="mobile-actions"><a href="{{ $bookingPath }}">{{ site_copy('shared', 'book_a_service') }}</a>
@if($business->phone)<a href="tel:{{ preg_replace('/[^+0-9]/','',$business->phone) }}">{{ site_copy('shared', 'call_now') }}</a>@else<a href="{{ $contactPath }}">{{ site_copy('shared', 'contact_us') }}</a>@endif
</div>
@endunless
</body></html>
