<!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
@php
    $category=request()->route('category');
    $pageTitle=($category?->seo_title ?: ($title ?? 'Appliance repair in Kolkata')).' | '.$business->business_name;
    $description=$category?->seo_description ?: ($category?->summary ?: 'Explore '.($title ?? 'home appliance repairs').' with Repair Group in Kolkata. Check services and request a visit.');
@endphp
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="website">
<meta property="og:image" content="{{ asset('service.jpg') }}">
@if(!app()->isProduction() || request()->is('book/*','confirmation'))
<meta name="robots" content="noindex,nofollow">
@endif
@if($category)
<script type="application/ld+json">{!! Illuminate\Support\Js::encode(['@context'=>'https://schema.org','@type'=>'Service','name'=>$category->name,'description'=>$description,'areaServed'=>$business->areas ?? 'Kolkata']) !!}</script>
@elseif(request()->is('/') && $business->address && $business->phone)
<script type="application/ld+json">{!! Illuminate\Support\Js::encode(['@context'=>'https://schema.org','@type'=>'LocalBusiness','name'=>$business->business_name,'address'=>$business->address,'telephone'=>$business->phone,'url'=>url('/')]) !!}</script>
@endif
@vite(['resources/css/app.css','resources/scss/app.scss','resources/js/app.js'])
</head>
<body>
<a class="sr-only focus:not-sr-only" href="#main">Skip to content</a>
<div class="strip"><div class="wrap flex justify-between">
<span class="flex items-center gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22S4 14 4 9a8 8 0 0 1 16 0q0 5-8 13Z"/><circle cx="12" cy="9" r="3"/></svg>{{ $business->areas ?? 'Kolkata & surrounding areas' }}</span>
@if($business->phone)<a href="tel:{{ preg_replace('/[^+0-9]/','',$business->phone) }}">Call now</a>@elseif(!app()->isProduction())<span>Local preview</span>@endif</div></div>
<header class="site-header wrap flex items-center justify-between">
<a class="logo" href="/" aria-label="{{ $business->business_name }} home">
@if($business->logo)<img src="/storage/{{ $business->logo }}" alt="{{ $business->business_name }}" height="44" style="max-height:44px;max-width:120px">@else
<svg width="40" height="44" viewBox="0 0 40 44" aria-hidden="true"><path fill="#1056c7" d="M1 15 20 1l19 14v25H1Z"/><path fill="white" d="M10 31 21 20a8 8 0 0 1 10-10l-6 6 4 4 6-6a8 8 0 0 1-10 10L14 35Z"/><path stroke="#da263b" stroke-width="4" d="M1 42h38"/></svg>
@if($business->business_name === 'Repair Group')Repair<span>Group</span>@else{{ $business->business_name }}@endif @endif</a>
<nav id="menu" aria-label="Main"><a href="/#services">Services</a><a href="/#process">How it works</a><a href="/amc">AMC</a><a href="/commercial">Commercial</a><a href="/contact">Contact</a></nav>
<a class="btn" href="/#services">Book a service →</a>
<button class="toggle" aria-label="Menu" aria-controls="menu" aria-expanded="false">☰</button>
</header>
<main id="main">{{ $slot }}</main>
<footer class="site-footer">
    <div class="wrap grid sm:grid-cols-3 gap-6">
        <div><strong>{{ $business->business_name }}</strong><br>{{ $business->areas ?? 'Kolkata and surrounding areas' }}</div>
        <div class="grid gap-3"><a href="/services">All services</a><a href="/amc">Maintenance plans</a><a href="/commercial">Commercial HVAC</a><a href="/#faq">Booking FAQs</a></div>
        <div class="grid gap-3"><a href="/about">About us</a><a href="/reviews">Customer reviews</a><a href="/contact">Contact us</a><x-contact-links :business="$business"/>
        @foreach($business->social_links ?? [] as $network=>$link)
            @if(is_string($link) && str_starts_with($link,'https://') && filter_var($link,FILTER_VALIDATE_URL))
                <a href="{{ $link }}" rel="noopener noreferrer">{{ $network }} ↗</a>
            @endif
        @endforeach
        </div>
    </div>
</footer>
@unless(request()->is('book/*','confirmation'))
<div class="mobile-actions"><a href="/services">Book a service →</a>
@if($business->phone)<a href="tel:{{ preg_replace('/[^+0-9]/','',$business->phone) }}">Call now</a>@else<a href="/contact">Contact us</a>@endif
</div>
@endunless
</body></html>
