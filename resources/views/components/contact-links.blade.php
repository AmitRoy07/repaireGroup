@props(['business'])
@if($business->phone)<a href="tel:{{ preg_replace('/[^+0-9]/','',$business->phone) }}">{{ site_copy('shared', 'call') }} {{ $business->phone }}</a>@endif
@if($business->whatsapp)<a href="https://wa.me/{{ preg_replace('/\D/','',$business->whatsapp) }}">{{ site_copy('shared', 'whatsapp_2') }}</a>@endif
