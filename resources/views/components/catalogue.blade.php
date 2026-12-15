@props(['categories', 'selection' => false, 'slider' => false])
    <div class="catalogue-heading">
        <h2 class="mb-0!">{{ $slider ? site_copy('home', 'services_heading') : site_copy('shared', $selection ? 'browse_repair_services' : 'our_services') }}</h2>
        @if($selection)
        <label class="search" hidden><span class="sr-only">{{ site_copy('shared', 'search_appliances_and_services') }}</span>
            <x-site-icon name="search"/>
            <input type="search" placeholder="{{ site_copy('shared', 'service_search_placeholder') }}">
        </label>
        @endif
    </div>
    <div role="status" id="results"
        data-no-match="{{ site_copy('shared', 'search_no_match') }}"
        data-singular="{{ site_copy('shared', 'search_match_singular') }}"
        data-plural="{{ site_copy('shared', 'search_match_plural') }}"></div>
    @if($slider)
    @php($sliderSettings = app(\App\Services\SiteContent::class)->pages()->get('home')?->copy ?? [])
    <div class="service-slider" data-service-slider
        data-autoplay="{{ ! empty($sliderSettings['slider_autoplay']) ? '1' : '0' }}"
        data-interval="{{ max(3, min(30, (int) ($sliderSettings['slider_speed'] ?? 5))) }}"
        data-desktop="{{ max(1, min(6, (int) ($sliderSettings['slider_desktop'] ?? 5))) }}">
    @endif
    <div @class(['catalogue-grid', 'service-slider__track' => $slider]) @if($slider) id="home-service-track" @endif>
        @forelse($categories as $c)
        <a @class(['card appliance', 'appliance--select' => $selection]) href="/services/{{ $c->slug }}" @if($selection) data-search="{{ $c->slug }} {{ $c->services->pluck('name')->join(' ') }}" @endif>
            @if($slider)<div class="service-tile-content">@endif
            <span class="catalogue-arrow" aria-hidden="true">↗</span>
            <x-appliance-photo :slug="$c->slug" :image="$c->image" :width="150" :height="150" :sizes="$slider ? '(max-width: 599px) 144px, 96px' : null"/>
            <div class="appliance__details">
                <strong>{{ $c->name }}</strong>
                @if($selection)
                    <div class="appliance__meta">
                        @if($c->summary)<p>{{ $c->summary }}</p>@endif
                        @if($c->types)<p>{{ $c->types }}</p>@endif
                    </div>
                    <span class="appliance__select">{{ site_copy('categories', 'select_appliance') }} <span aria-hidden="true">→</span></span>
                @endif
            </div>
            @if($slider)</div>@endif
        </a>
        @empty <p>{{ site_copy('shared', 'there_are_no_services_available_right_now') }}</p>
        @endforelse
    </div>
    @if($slider)
        <div class="service-slider__controls" hidden>
            <button type="button" data-slider-prev aria-controls="home-service-track" aria-label="{{ site_copy('shared', 'previous_services') }}"><x-site-icon name="previous"/></button>
            <button type="button" data-slider-next aria-controls="home-service-track" aria-label="{{ site_copy('shared', 'next_services') }}"><x-site-icon name="next"/></button>
        </div>
    </div>
    @endif
