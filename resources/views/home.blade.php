<x-layout>
<section class="hero">
    <div class="wrap grid items-center">
        <div>
            <small>APPLIANCE SERVICES IN KOLKATA</small>
            @if($banner)
            <h1>{{ $banner->title }}</h1><p>{{ $banner->description }}</p>
            <a class="btn" href="{{ preg_match('~^/[a-zA-Z0-9/#_-]*$~D',$banner->cta_link ?? '') && !str_starts_with($banner->cta_link,'//') ? $banner->cta_link : '/services' }}">{{ $banner->cta_label ?: 'Find a service' }} →</a>
            @else
            <h1>Home appliances<br>in <em>good hands.</em></h1>
            <p>From AC servicing to fridge repairs, check prices and request a visit at a time that works for you.</p>
            <div class="flex gap-5 items-center flex-wrap">
                <a class="btn" href="#services">Find a service →</a>
                <a href="#process">How it works ↓</a>
            </div>
            @endif
        </div>
        <img src="{{ $banner?->image ? '/storage/'.$banner->image : '/service.jpg' }}" width="1536" height="1024" fetchpriority="high" alt="Technician removing the filter from a wall-mounted AC">
    </div>
</section>
<section class="wrap blockspace" id="services">
    <x-catalogue :categories="$categories"/>
</section>
<section class="wrap grid md:grid-cols-2 gap-5 mb-10">
    <a class="card dark" href="/amc"><small>AMC & CAMC</small><h2>Plan for regular care →</h2><p>Compare annual servicing and comprehensive cover.</p></a>
    <a class="card" href="/commercial"><small>FOR BUSINESSES</small><h2>Commercial cooling →</h2><p>Explore office AC, building HVAC and project enquiries.</p></a>
</section>
<section id="process"><div class="wrap blockspace">
    <small>HOW IT WORKS</small><h2>Request a visit in three steps</h2>
    <ol class="grid md:grid-cols-3 gap-6">
        @foreach(['Choose a service'=>'Select your appliance and compare services and prices.', 'Pick a time'=>'Enter your address and choose a preferred date and time.', 'Confirm by phone'=>'A booking request is pending until the team confirms your visit.'] as $step=>$detail)
        <li><b>0{{ $loop->iteration }}</b><strong>{{ $step }}</strong><p>{{ $detail }}</p></li>
        @endforeach
    </ol>
</div></section>
<section id="faq" class="wrap blockspace grid md:grid-cols-2 gap-6">
    <div><small>BOOKING HELP</small><h2>Common questions</h2></div>
    <div>
        @foreach($questions as $faq)
        <details><summary>{{ $faq->question }}</summary><p>{{ $faq->answer }}</p></details>
        @endforeach
        @foreach(['Where is service available?'=>'We cover Kolkata and surrounding areas. Provide your PIN code so the team can check your location.', 'What does “from” mean?'=>'It shows the starting price. The final amount depends on the repair and any parts needed. Prices in this preview are examples.', 'Do I need to pay online?'=>'No. The form only requests a visit. It does not collect payment details.', 'Is my appointment confirmed immediately?'=>'No. The date and time are preferences. This local preview saves test requests only and does not arrange real visits.'] as $question=>$answer)
        <details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
        @endforeach
    </div>
</section>
<section class="wrap blockspace">
    <small>WHY CHOOSE REPAIR GROUP</small><h2>Know what you’re requesting</h2>
    <div class="grid md:grid-cols-3 gap-6">
        <p>Check the starting price before sharing contact details.</p>
        <p>Request a time without signing up or paying online.</p>
        <p>Keep a reference number for your follow-up call.</p>
    </div>
    <h2>Customer reviews</h2><x-reviews :reviews="$reviews"/>
    <a href="/reviews">All reviews →</a>
</section>
<section class="wrap card dark">
    <h2>Are we in your area?</h2>
    <p>For Kolkata and surrounding areas, share your PIN code to check coverage.</p>
    <a class="btn mt-4" href="/contact">Contact us →</a>
</section>
</x-layout>


