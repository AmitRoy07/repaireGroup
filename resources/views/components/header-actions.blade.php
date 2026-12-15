@props(['business', 'shared', 'bookingPath', 'contactPath'])
<div class="header-actions">
    @foreach(($shared['header_action_order'] ?? null) === 'booking_first' ? ['booking', 'call'] : ['call', 'booking'] as $action)
        @if($action === 'call')
            @if(empty($shared['hide_header_call']))
                @if($business->phone)
                    <a class="header-call" href="tel:{{ preg_replace('/[^+0-9]/', '', $business->phone) }}" aria-label="{{ site_copy('shared', 'call_now') }} {{ $business->phone }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.5 3a2 2 0 0 1-.6 1.7L7.7 9.7a16 16 0 0 0 6.6 6.6l1.3-1.3a2 2 0 0 1 1.7-.6l3 .5a2 2 0 0 1 1.7 2Z"/></svg>
                        <span>{{ $business->phone }}</span>
                    </a>
                @else
                    <a class="header-call" href="{{ $contactPath }}" aria-label="{{ site_copy('shared', 'contact_us') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        <span>{{ site_copy('shared', 'contact_us') }}</span>
                    </a>
                @endif
            @endif
        @else
            @if(empty($shared['hide_header_booking']))
                <a class="btn" href="{{ $bookingPath }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                    {{ site_copy('shared', 'book_a_service') }}
                </a>
            @endif
        @endif
    @endforeach
</div>
