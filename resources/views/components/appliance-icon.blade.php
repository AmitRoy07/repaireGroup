@props(['slug'])
@php
    $supported = ['ac', 'refrigerator', 'washing-machine', 'microwave', 'geyser', 'tv', 'office-ac'];
    $symbol = in_array($slug, $supported, true) ? $slug : 'appliance';
@endphp
<svg width="48" height="48" viewBox="0 0 48 48" aria-hidden="true">
    <use href="/icons.svg#{{ $symbol }}"/>
</svg>
