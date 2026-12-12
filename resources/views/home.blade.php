<x-layout>
<section class="hero site-hero">
    <div class="wrap site-hero__grid">
        <div>
            <small>APPLIANCE SERVICES IN KOLKATA</small>
            @if($banner)
            <h1>{{ $banner->title }}</h1><p>{{ $banner->description }}</p>
            <a class="btn" href="{{ preg_match('~^/[a-zA-Z0-9/#_-]*$~D',$banner->cta_link ?? '') && !str_starts_with($banner->cta_link,'//') ? $banner->cta_link : '/services' }}">{{ $banner->cta_label ?: 'Find a service' }} →</a>
            @else
            <h1>Appliance repair<br>in <em>Kolkata.</em></h1>
            <p>Find a service, see the starting price and request a visit for your home or office.</p>
            <div class="hero-actions">
                <a class="btn" href="#services">Find a service →</a>
                <a href="#process">How it works ↓</a>
            </div>
            @endif
        </div>
        <div class="hero-media">
        <img src="{{ $banner?->image ? '/storage/'.$banner->image : '/service.jpg' }}" width="1536" height="1024" fetchpriority="high" alt="{{ $banner?->image ? $banner->title : 'Technician removing the filter from a wall-mounted AC' }}">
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
    <a class="card pathway" href="/amc"><small>AMC & CAMC</small><h2>Plan for regular care →</h2><p>Compare annual servicing and comprehensive cover.</p></a>
    <a class="card pathway" href="/commercial"><small>FOR BUSINESSES</small><h2>Commercial cooling →</h2><p>Explore office AC, building HVAC and project enquiries.</p></a>
</section>
<section id="process"><div class="wrap blockspace">
    <small>HOW IT WORKS</small><h2>Request a visit in three steps</h2>
    <ol class="grid md:grid-cols-3 gap-6">
        @foreach(['Choose a service'=>'Select your appliance and compare services and prices.', 'Pick a time'=>'Enter your address and choose a preferred date and time.', 'Confirm by phone'=>'A booking request is pending until the team confirms your visit.'] as $step=>$detail)
        <li><b aria-hidden="true">{{ $loop->iteration }}</b><strong>{{ $step }}</strong><p>{{ $detail }}</p></li>
        @endforeach
    </ol>
</div></section>
<section id="faq" class="wrap blockspace grid md:grid-cols-2 gap-6">
    <div><small>BOOKING HELP</small><h2>Common questions</h2></div>
    <div>
        @foreach($questions as $faq)
        <details><summary>{{ $faq->question }}</summary><p>{{ $faq->answer }}</p></details>
        @endforeach
        @if($questions->isEmpty())<a href="/contact">Send us a question →</a>@endif
    </div>
</section>
@if($reviews->isNotEmpty())
<section class="wrap blockspace">
    <h2>Customer reviews</h2><x-reviews :reviews="$reviews"/>
    <a href="/reviews">All reviews →</a>
</section>
@endif
<section class="coverage">
    <div class="wrap coverage__inner">
        <div><h2>Check your service area</h2><p>Share your PIN code for coverage in and around Kolkata.</p></div>
        <a class="btn" href="/contact">Contact us →</a>
    </div>
</section>
</x-layout>
