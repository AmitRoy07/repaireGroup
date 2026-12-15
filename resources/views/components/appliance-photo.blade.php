@props(['slug', 'image' => null, 'width' => 480, 'height' => 320, 'loading' => 'lazy'])

@php
    $photo = match ($slug) {
        'office-ac' => 'ac',
        'ac', 'refrigerator', 'washing-machine', 'microwave', 'geyser', 'tv' => $slug,
        default => null,
    };
    $fallbacks = app(\App\Services\SiteContent::class)->pages()->get('shared')?->copy['appliance_fallbacks'] ?? [];
    $uploaded = $image ?: ($fallbacks[$slug] ?? ($photo ? ($fallbacks[$photo] ?? null) : ($fallbacks['other'] ?? null)));
    $source = $uploaded
        ? \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk'))->url($uploaded)
        : ($photo ? asset("appliance-photos/{$photo}-300.webp") : null);
@endphp

@if($source)
    <img {{ $attributes->class(['appliance-photo--fallback' => !$uploaded]) }} src="{{ $source }}" alt="" width="{{ $width }}" height="{{ $height }}" loading="{{ $loading }}" decoding="async">
@endif
