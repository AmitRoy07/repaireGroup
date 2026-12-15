<x-layout>
<x-cms-layout page="home">
<x-slot:hero>
<section class="home-hero site-hero" aria-labelledby="home-hero-title">
    <div class="home-hero__grid">
        <div class="home-hero__content">
            <small class="home-hero__eyebrow">{{ site_copy('home', 'appliance_services_in_kolkata') }}</small>
            <h1 class="home-hero__title" id="home-hero-title">{{ site_copy('home', 'hero_heading') }}</h1>
            <p class="home-hero__description">{{ site_copy('home', 'hero_description') }}</p>
            <div class="home-hero__actions">
                <a class="btn" href="{{ app(\App\Services\SiteContent::class)->localLink(site_copy('home', 'hero_button_link')) ?? '/services' }}">{{ site_copy('home', 'hero_button_label') }}</a>
                @if($business->phone)
                    <a class="home-hero__secondary" href="tel:{{ preg_replace('/[^+0-9]/', '', $business->phone) }}"><x-site-icon name="phone"/> {{ site_copy('shared', 'call_now') }}</a>
                @else
                    <a class="home-hero__secondary" href="/contact">{{ site_copy('shared', 'contact_us') }}</a>
                @endif
            </div>
            <svg class="home-hero__curve" viewBox="0 0 100 400" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#80b9eb" d="M0 0H86C-18 140 145 255 43 400H0Z"/>
                <path fill="#0d47a1" d="M0 0H72C-32 140 131 255 29 400H0Z"/>
            </svg>
        </div>
        <div class="home-hero__visual">
        @php($defaultHeroImage = app(\App\Services\SiteContent::class)->pageImage('home'))
        <picture>
            @unless($defaultHeroImage)
                <source media="(max-width: 760px)" type="image/webp" srcset="{{ asset('appliance-photos/home-compact-400.webp') }} 400w, {{ asset('appliance-photos/home-compact-700.webp') }} 700w" sizes="100vw">
                <source type="image/webp" srcset="{{ asset('appliance-photos/home-lineup-800.webp') }} 800w, {{ asset('appliance-photos/home-lineup-1200.webp') }} 1200w" sizes="52vw">
            @endunless
            <img src="{{ $defaultHeroImage ?? asset('appliance-photos/home-lineup.jpg') }}" width="1536" height="1024" fetchpriority="high" alt="{{ site_copy('home', 'hero_image_description') }}">
        </picture>
        <svg class="home-hero__mobile-curve" viewBox="0 0 600 40" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#80b9eb" d="M0 0H600V15C400 53 200 5 0 29Z"/>
            <path fill="#0d47a1" d="M0 0H600V6C400 44 200 -4 0 20Z"/>
        </svg>
        </div>
    </div>
</section>
</x-slot>
<x-slot:catalogue>
<section class="wrap blockspace home-services" id="services">
    <x-catalogue :categories="$categories->where('slug', '!=', 'office-ac')" slider/>
</section>
</x-slot>
<x-slot:pathways>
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
</x-slot>
<x-slot:confidence>
<div class="wrap home-confidence home-confidence--with-reviews">
<x-cms-layout page="home" group="confidence">
<x-slot:trust>
<section aria-labelledby="trust-title">
    <h2 id="trust-title">{{ site_copy('home', 'why_choose') }}</h2>
    <p class="sr-only">{{ site_copy('home', 'details_before_a_request_copy') }}</p>
    <div class="trust-band__grid">
        @foreach($trustPoints as $point)
        <article class="trust-point">
            <x-home-symbol :name="$point->icon"/>
            <h3>{{ $point->title }}</h3>
        </article>
        @endforeach
    </div>
</section>
</x-slot>
<x-slot:review>
<section class="home-reviews" aria-labelledby="home-review-title">
    <h2 id="home-review-title">{{ site_copy('home', 'customer_reviews') }}</h2>
    @if($reviews->isNotEmpty())
    @php($review = $reviews->first())
    <a class="home-review-card" href="/reviews">
        @if($review->image)
            <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk'))->url($review->image) }}" alt="" loading="lazy" width="52" height="52">
        @else
            <span class="review-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($review->name, 0, 1)) }}</span>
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
</x-slot>
</x-cms-layout>
</div>
</x-slot>
</x-cms-layout>
</x-layout>
