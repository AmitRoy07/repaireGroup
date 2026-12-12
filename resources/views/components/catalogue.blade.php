@props(['categories'])
    <div class="catalogue-heading">
        <div><small>OUR SERVICES</small><h2 class="mb-0!">Browse repair services</h2></div>
        <label class="search" hidden><span class="sr-only">Search appliances and services</span>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
            <input type="search" placeholder="Try “AC installation” or “fridge”">
        </label>
    </div>
    <div role="status" id="results"></div>
    <div class="catalogue-grid">
        @forelse($categories as $c)
        <a class="card appliance" href="/services/{{ $c->slug }}" data-search="{{ $c->slug }} {{ $c->services->pluck('name')->join(' ') }}">
            <span class="catalogue-arrow" aria-hidden="true">↗</span>
            @if($c->image)<img src="/storage/{{ $c->image }}" alt="" loading="lazy" width="80" height="80">@else
            <svg width="48" height="48" aria-hidden="true"><use href="/icons.svg#{{ $c->slug }}"/></svg>@endif
            <strong>{{ $c->name }}</strong><p>{{ $c->summary }}</p>@if($c->types)<p>{{ $c->types }}</p>@endif
        </a>
        @empty <p>There are no services available right now.</p>
        @endforelse
        <a class="card appliance catalogue-help" data-catalogue-help href="/#faq"><span class="catalogue-arrow" aria-hidden="true">↗</span><svg width="48" height="48" viewBox="0 0 48 48" aria-hidden="true"><path d="M8 9h32v23H22l-9 7v-7H8zM16 17h16m-16 7h10" stroke="currentColor" stroke-width="2.4" fill="none" stroke-linejoin="round"/></svg><strong>Booking help</strong><p>Read common questions</p></a>
    </div>
