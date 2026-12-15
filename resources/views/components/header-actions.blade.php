@props(['business', 'shared', 'bookingPath', 'contactPath'])
<div class="header-actions">
    @foreach(($shared['header_action_order'] ?? null) === 'booking_first' ? ['booking', 'call'] : ['call', 'booking'] as $action)
        @if($action === 'call')
            @if(empty($shared['hide_header_call']))
                @if($business->phone)
                    <a class="header-call" href="tel:{{ preg_replace('/[^+0-9]/', '', $business->phone) }}" aria-label="{{ site_copy('shared', 'call_now') }} {{ $business->phone }}">
                        <x-site-icon name="phone"/>
                        <span>{{ $business->phone }}</span>
                    </a>
                @else
                    <a class="header-call" href="{{ $contactPath }}" aria-label="{{ site_copy('shared', 'contact_us') }}">
                        <x-site-icon name="email"/>
                        <span>{{ site_copy('shared', 'contact_us') }}</span>
                    </a>
                @endif
            @endif
        @else
            @if(empty($shared['hide_header_booking']))
                <a class="btn" href="{{ $bookingPath }}">
                    <x-site-icon name="booking"/>
                    {{ site_copy('shared', 'book_a_service') }}
                </a>
            @endif
        @endif
    @endforeach
</div>
