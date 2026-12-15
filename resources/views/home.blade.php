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
    <a class="card pathway" href="/amc">
        <span class="pathway-icon"><x-home-symbol name="calendar"/></span>
        <div><h2>{{ site_copy('home', 'amc_camc') }}</h2><p>{{ site_copy('home', 'compare_annual_servicing_and_copy_9') }}</p></div>
        <span class="pathway-arrow" aria-hidden="true">›</span>
    </a>
    <a class="card pathway" href="/commercial">
        <span class="pathway-icon"><x-home-symbol name="building"/></span>
        <div><h2>{{ site_copy('home', 'tender_projects') }}</h2><p>{{ site_copy('home', 'explore_office_ac_building_copy_11') }}</p></div>
        <span class="pathway-arrow" aria-hidden="true">›</span>
    </a>
</section>
<div class="wrap home-confidence home-confidence--with-reviews">
<section aria-labelledby="trust-title">
    <h2 id="trust-title">{{ site_copy('home', 'why_choose') }}</h2>
    <div class="trust-band__grid">
        @foreach([
            ['shield', 'service_details', 'details_before_a_request_copy'],
            ['tools', 'starting_prices', null],
            ['clock', 'preferred_times', 'choose_a_preferred_time_copy'],
            ['building', 'home_office', null],
            ['award', 'team_confirmation', 'confirmation_by_the_team_copy'],
        ] as [$icon, $title, $description])
        <article class="trust-point">
            <x-home-symbol :name="$icon"/>
            <h3>{{ site_copy('home', $title) }}</h3>
            @if($description)<p class="sr-only">{{ site_copy('home', $description) }}</p>@endif
        </article>
        @endforeach
    </div>
</section>
<section class="home-reviews" aria-labelledby="home-review-title">
    <h2 id="home-review-title">{{ site_copy('home', 'customer_reviews') }}</h2>
    @if($reviews->isNotEmpty())
    @php($review = $reviews->first())
    <a class="home-review-card" href="/reviews">
        @if($review->image)
            <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk'))->url($review->image) }}" alt="" loading="lazy" width="52" height="52">
        @endif
        <div>
            <strong>{{ $review->name }}</strong>
            @if($review->rating >= 1 && $review->rating <= 5)
                <span class="review-stars" aria-label="{{ $review->rating }} out of 5 stars">{{ str_repeat('★', (int) $review->rating) }}</span>
            @endif
            <p>{{ $review->review }}</p>
        </div>
    </a>
    @else
        <div class="home-review-card">
            <p>{{ site_copy('shared', 'no_customer_reviews_have_copy_27') }}</p>
        </div>
    @endif
</section>
</div>
</x-layout>
