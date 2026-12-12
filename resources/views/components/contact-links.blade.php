@props(['business'])
@if($business->phone)<a href="tel:{{ preg_replace('/[^+0-9]/','',$business->phone) }}">Call {{ $business->phone }}</a>@endif
@if($business->whatsapp)<a href="https://wa.me/{{ preg_replace('/\D/','',$business->whatsapp) }}">WhatsApp ↗</a>@endif
