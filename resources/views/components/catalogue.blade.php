@props(['categories', 'selection' => false])
    <div class="catalogue-heading">
        <div><small>{{ site_copy('shared', 'our_services') }}</small><h2 class="mb-0!">{{ site_copy('shared', 'browse_repair_services') }}</h2></div>
        <label class="search" hidden><span class="sr-only">{{ site_copy('shared', 'search_appliances_and_services') }}</span>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
            <input type="search" placeholder="{{ site_copy('shared', 'service_search_placeholder') }}">
        </label>
    </div>
    <div role="status" id="results"
        data-no-match="{{ site_copy('shared', 'search_no_match') }}"
        data-singular="{{ site_copy('shared', 'search_match_singular') }}"
        data-plural="{{ site_copy('shared', 'search_match_plural') }}"></div>
    <div class="catalogue-grid">
        @forelse($categories as $c)
        <a @class(['card appliance', 'appliance--select' => $selection]) href="/services/{{ $c->slug }}" data-search="{{ $c->slug }} {{ $c->services->pluck('name')->join(' ') }}">
            <span class="catalogue-arrow" aria-hidden="true">↗</span>
            @if($c->image)<img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk'))->url($c->image) }}" alt="" loading="lazy" width="80" height="80">@else
            <x-appliance-icon :slug="$c->slug" />@endif
            <div class="appliance__details">
                <strong>{{ $c->name }}</strong>
                <p>{{ $c->summary }}</p>
                @if($c->types)<p>{{ $c->types }}</p>@endif
                @if($selection)<span class="appliance__select">{{ site_copy('categories', 'select_appliance') }} <span aria-hidden="true">→</span></span>@endif
            </div>
        </a>
        @empty <p>{{ site_copy('shared', 'there_are_no_services_available_right_now') }}</p>
        @endforelse
        <a class="card appliance catalogue-help" data-catalogue-help href="/#faq"><span class="catalogue-arrow" aria-hidden="true">↗</span><svg width="48" height="48" viewBox="0 0 48 48" aria-hidden="true"><path d="M8 9h32v23H22l-9 7v-7H8zM16 17h16m-16 7h10" stroke="currentColor" stroke-width="2.4" fill="none" stroke-linejoin="round"/></svg><strong>{{ site_copy('shared', 'booking_help') }}</strong><p>{{ site_copy('shared', 'read_common_questions') }}</p></a>
    </div>
