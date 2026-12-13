<x-layout>
<section class="hero site-hero">
    <div class="wrap site-hero__grid">
        <div>
            <small>{{ site_copy('home', 'appliance_services_in_kolkata') }}</small>
            @if($banner)
            <h1>{{ $banner->title }}</h1><p>{{ $banner->description }}</p>
            <a class="btn" href="{{ preg_match('~^/[a-zA-Z0-9/#_-]*$~D',$banner->cta_link ?? '') && !str_starts_with($banner->cta_link,'//') ? $banner->cta_link : '/services' }}">{{ $banner->cta_label ?: site_copy('home', 'banner_default_action') }} →</a>
            @else
            <h1>{{ site_copy('home', 'hero_title') }}<br>{{ site_copy('home', 'hero_second_line') }} <em>{{ site_copy('home', 'hero_highlight') }}</em></h1>
            <p>{{ site_copy('home', 'hero_description') }}</p>
            <div class="hero-actions">
                <a class="btn" href="#services">{{ site_copy('home', 'find_a_service') }}</a>
                <a href="#process">{{ site_copy('home', 'how_it_works') }}</a>
            </div>
            @endif
        </div>
        <div class="hero-media">
        <img src="{{ $banner?->image ? \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk'))->url($banner->image) : '/service.webp' }}" width="1536" height="1024" fetchpriority="high" alt="{{ $banner?->image ? $banner->title : site_copy('home', 'hero_image_description') }}">
        <svg class="hero-motion" viewBox="0 0 180 70" fill="none" aria-hidden="true">
            <path class="hero-motion__track" d="M3 36h38l11-14 16 32 16-45 18 33 12-6h62"/>
            <path class="hero-motion__line" pathLength="100" d="M3 36h38l11-14 16 32 16-45 18 33 12-6h62"/>
            <circle cx="176" cy="36" r="3" fill="currentColor"/>
        </svg>
        </div>
    </div>
</section>
<section class="wrap blockspace" id="services">
    <x-catalogue :categories="$categories"/>
</section>
<section class="wrap service-pathways grid md:grid-cols-2">
    <a class="card pathway" href="/amc"><small>{{ site_copy('home', 'amc_camc') }}</small><h2>{{ site_copy('home', 'plan_for_regular_care') }}</h2><p>{{ site_copy('home', 'compare_annual_servicing_and_copy_9') }}</p></a>
    <a class="card pathway" href="/commercial"><small>{{ site_copy('home', 'for_businesses') }}</small><h2>{{ site_copy('home', 'commercial_cooling') }}</h2><p>{{ site_copy('home', 'explore_office_ac_building_copy_11') }}</p></a>
</section>
<section id="process"><div class="wrap blockspace">
    <small>{{ site_copy('home', 'how_it_works_2') }}</small><h2>{{ site_copy('home', 'request_a_visit_in_three_steps') }}</h2>
    <ol class="grid md:grid-cols-3 gap-6">
        @foreach([1, 2, 3] as $number)
        <li>
            <b aria-hidden="true">{{ $number }}</b>
            <strong>{{ site_copy('home', "step_{$number}_title") }}</strong>
            <p>{{ site_copy('home', "step_{$number}_description") }}</p>
        </li>
        @endforeach
    </ol>
</div></section>
<section id="faq" class="wrap blockspace grid md:grid-cols-2 gap-6">
    <div class="faq-intro">
        <small>{{ site_copy('home', 'booking_help') }}</small>
        <h2>{{ site_copy('home', 'common_questions') }}</h2>
        <figure class="faq-image">
            <img src="{{ $business->faq_image ? \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk'))->url($business->faq_image) : '/service.webp' }}"
                width="1536" height="1024" loading="lazy" decoding="async"
                alt="{{ $business->faq_image_alt ?: site_copy('home', 'hero_image_description') }}">
        </figure>
    </div>
    <div>
        @foreach($questions as $faq)
        <details><summary>{{ $faq->question }}</summary><p>{{ $faq->answer }}</p></details>
        @endforeach
        @if($questions->isEmpty())<a href="/contact">{{ site_copy('home', 'send_us_a_question') }}</a>@endif
    </div>
</section>
@if($reviews->isNotEmpty())
<section class="wrap blockspace">
    <h2>{{ site_copy('home', 'customer_reviews') }}</h2><x-reviews :reviews="$reviews"/>
    <a href="/reviews">{{ site_copy('home', 'all_reviews') }}</a>
</section>
@endif
<section class="coverage">
    <div class="wrap coverage__inner">
        <div><h2>{{ site_copy('home', 'check_your_service_area') }}</h2><p>{{ site_copy('home', 'share_your_pin_code_copy_19') }}</p></div>
        <a class="btn" href="/contact">{{ site_copy('home', 'contact_us') }}</a>
    </div>
</section>
</x-layout>
