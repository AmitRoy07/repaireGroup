@props(['categories'])
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div><small>OUR SERVICES</small><h2 class="mb-0!">What needs fixing?</h2></div>
        <label class="search" hidden><span class="sr-only">Search appliances and services</span>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
            <input type="search" placeholder="Try “AC installation” or “fridge”">
        </label>
    </div>
    <div role="status" id="results"></div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @forelse($categories as $c)
        <a class="card appliance" href="/services/{{ $c->slug }}" data-search="{{ $c->slug }} {{ $c->services->pluck('name')->join(' ') }}">
            <span class="float-right" aria-hidden="true">↗</span>
            @if($c->image)<img src="/storage/{{ $c->image }}" alt="" loading="lazy" width="80" height="80">@else
            <svg width="48" height="48" aria-hidden="true"><use href="/icons.svg#{{ $c->slug }}"/></svg>@endif
            <strong>{{ $c->name }}</strong><p>{{ $c->summary }}</p>@if($c->types)<p>{{ $c->types }}</p>@endif
        </a>
        @empty <p>There are no services available right now.</p>
        @endforelse
        <a class="card dark" href="/#faq">Booking help ↘<strong>Have a question?</strong><p>Read our FAQs</p></a>
    </div>

