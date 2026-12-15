<x-layout>
<section class="hero site-hero">
    <div class="wrap site-hero__grid">
        <div>
            <small>{{ site_copy('home', 'appliance_services_in_kolkata') }}</small>
            @if($banner)
            <h1>{{ $banner->title }}</h1><p>{{ $banner->description }}</p>
            <div class="hero-actions">
                <a class="btn" href="{{ preg_match('~^/[a-zA-Z0-9/#_-]*$~D',$banner->cta_link ?? '') && !str_starts_with($banner->cta_link,'//') ? $banner->cta_link : '/services' }}">{{ $banner->cta_label ?: site_copy('home', 'banner_default_action') }} →</a>
                @if($business->phone)
                    <a href="tel:{{ preg_replace('/[^+0-9]/', '', $business->phone) }}">{{ site_copy('shared', 'call_now') }}</a>
                @else
                    <a href="/contact">{{ site_copy('shared', 'contact_us') }}</a>
                @endif
            </div>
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
        <img @class(['hero-media__default' => ! $banner?->image]) src="{{ $banner?->image ? \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk'))->url($banner->image) : '/appliance-photos/home-compact.jpg' }}" width="1456" height="600" fetchpriority="high" alt="{{ $banner?->image ? $banner->title : site_copy('home', 'hero_image_description') }}">
        </div>
    </div>
</section>
<section class="wrap blockspace home-services" id="services">
    <x-catalogue :categories="$categories->where('slug', '!=', 'office-ac')" slider/>
</section>
<section class="wrap service-pathways grid md:grid-cols-2">
    <a class="card pathway" href="/amc"><small>{{ site_copy('home', 'amc_camc') }}</small><h2>{{ site_copy('home', 'plan_for_regular_care') }}</h2><p>{{ site_copy('home', 'compare_annual_servicing_and_copy_9') }}</p></a>
    <a class="card pathway" href="/commercial"><small>{{ site_copy('home', 'for_businesses') }}</small><h2>{{ site_copy('home', 'commercial_cooling') }}</h2><p>{{ site_copy('home', 'explore_office_ac_building_copy_11') }}</p></a>
</section>
<div @class(['wrap home-confidence', 'home-confidence--with-reviews' => $reviews->isNotEmpty()])>
<section aria-labelledby="trust-title">
    <h2 id="trust-title">{{ site_copy('home', 'why_choose') }}</h2>
    <div class="trust-band__grid">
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
<section class="home-reviews" aria-labelledby="home-review-title">
    <h2 id="home-review-title">{{ site_copy('home', 'customer_reviews') }}</h2><x-reviews :reviews="$reviews->take(1)"/>
    <a href="/reviews">{{ site_copy('home', 'all_reviews') }}</a>
</section>
@endif
</div>
</x-layout>
