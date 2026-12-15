<x-layout>
<x-cms-layout page="home">
<x-slot:hero>
<section class="hero site-hero">
    <div class="wrap site-hero__grid">
        <div>
            <small>{{ site_copy('home', 'appliance_services_in_kolkata') }}</small>
            <h1>{{ site_copy('home', 'hero_heading') }}</h1>
            <p>{{ site_copy('home', 'hero_description') }}</p>
            <div class="hero-actions">
                <a class="btn" href="{{ app(\App\Services\SiteContent::class)->localLink(site_copy('home', 'hero_button_link')) ?? '/services' }}">{{ site_copy('home', 'hero_button_label') }}</a>
                @if($business->phone)
                    <a href="tel:{{ preg_replace('/[^+0-9]/', '', $business->phone) }}">{{ site_copy('shared', 'call_now') }}</a>
                @else
                    <a href="/contact">{{ site_copy('shared', 'contact_us') }}</a>
                @endif
            </div>
        </div>
        <div class="hero-media">
        @php($defaultHeroImage = app(\App\Services\SiteContent::class)->pageImage('home'))
        <img @class(['hero-media__default' => ! $defaultHeroImage]) src="{{ $defaultHeroImage ?? asset('appliance-photos/home-compact.jpg') }}" width="1456" height="600" fetchpriority="high" alt="{{ site_copy('home', 'hero_image_description') }}">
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
