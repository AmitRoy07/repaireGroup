<x-layout>
<section class="hero site-hero">
    <div class="wrap site-hero__grid">
        <div>
            <small>{{ site_copy('home', 'appliance_services_in_kolkata') }}</small>
            @if($banner)
            <h1>{{ $banner->title }}</h1><p>{{ $banner->description }}</p>
            <a class="btn" href="{{ preg_match('~^/[a-zA-Z0-9/#_-]*$~D',$banner->cta_link ?? '') && !str_starts_with($banner->cta_link,'//') ? $banner->cta_link : '/services' }}">{{ $banner->cta_label ?: site_copy('home', 'banner_default_action') }} →</a>
            @else
            <h1>{{ site_copy('home', 'hero_title') }} <br>{{ site_copy('home', 'hero_second_line') }} <em>{{ site_copy('home', 'hero_highlight') }}</em></h1>
            <p>{{ site_copy('home', 'hero_description') }}</p>
            <div class="hero-actions">
                <a class="btn" href="/services">{{ site_copy('home', 'find_a_service') }}</a>
                @if($business->phone)
                    <a href="tel:{{ preg_replace('/[^+0-9]/', '', $business->phone) }}">{{ site_copy('shared', 'call_now') }}</a>
                @else
                    <a href="/contact">{{ site_copy('shared', 'contact_us') }}</a>
                @endif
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
<section class="wrap blockspace home-services" id="services">
    <x-catalogue :categories="$categories"/>
</section>
<section class="wrap service-pathways grid md:grid-cols-2">
    <a class="card pathway" href="/amc"><small>{{ site_copy('home', 'amc_camc') }}</small><h2>{{ site_copy('home', 'plan_for_regular_care') }}</h2><p>{{ site_copy('home', 'compare_annual_servicing_and_copy_9') }}</p></a>
    <a class="card pathway" href="/commercial"><small>{{ site_copy('home', 'for_businesses') }}</small><h2>{{ site_copy('home', 'commercial_cooling') }}</h2><p>{{ site_copy('home', 'explore_office_ac_building_copy_11') }}</p></a>
</section>
<section class="trust-band">
    <div class="wrap trust-band__grid">
        @foreach([
            ['details_before_a_request', 'details_before_a_request_copy'],
            ['choose_a_preferred_time', 'choose_a_preferred_time_copy'],
            ['confirmation_by_the_team', 'confirmation_by_the_team_copy'],
        ] as [$title, $description])
        <article class="trust-point">
            <span aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12.5 9.5 17 19 7.5"/><circle cx="12" cy="12" r="9"/></svg></span>
            <div><h3>{{ site_copy('home', $title) }}</h3><p>{{ site_copy('home', $description) }}</p></div>
        </article>
        @endforeach
    </div>
</section>
@if($reviews->isNotEmpty())
<section class="wrap blockspace">
    <h2>{{ site_copy('home', 'customer_reviews') }}</h2><x-reviews :reviews="$reviews"/>
    <a href="/reviews">{{ site_copy('home', 'all_reviews') }}</a>
</section>
@endif
</x-layout>
