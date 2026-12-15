@props(['name'])
@php
    $icons = [
        'calendar' => 'calendar-check', 'building' => 'building', 'shield' => 'shield-alt',
        'tools' => 'tools', 'gear' => 'cogs', 'clock' => 'clock', 'award' => 'award',
        'phone' => 'phone', 'booking' => 'calendar-alt', 'email' => 'envelope',
        'search' => 'search', 'previous' => 'angle-left', 'next' => 'angle-right', 'check' => 'check',
        'location' => 'map-marker-alt', 'support' => 'headset', 'verified' => 'shield-alt', 'star' => 'star',
    ];
@endphp
@php($icon = config('site_icons.'.($icons[$name] ?? 'circle')))
<svg {{ $attributes->class(['las', 'site-icon']) }} viewBox="0 0 {{ $icon['width'] }} 1024" aria-hidden="true" focusable="false">
    <path fill="currentColor" transform="translate(0 896) scale(1 -1)" d="{{ $icon['path'] }}"/>
</svg>
