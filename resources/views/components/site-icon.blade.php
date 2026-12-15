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
<i {{ $attributes->class(['las', 'la-'.($icons[$name] ?? 'circle')]) }} aria-hidden="true"></i>
