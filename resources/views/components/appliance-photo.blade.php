@props(['slug', 'image' => null, 'width' => 480, 'height' => 320, 'loading' => 'lazy', 'sizes' => null])

@php
    $photo = match ($slug) {
        'office-ac' => 'ac',
        'ac', 'refrigerator', 'washing-machine', 'microwave', 'geyser', 'tv' => $slug,
        default => null,
    };
    $fallbacks = app(\App\Services\SiteContent::class)->pages()->get('shared')?->copy['appliance_fallbacks'] ?? [];
    $uploaded = $image ?: ($fallbacks[$slug] ?? ($photo ? ($fallbacks[$photo] ?? null) : ($fallbacks['other'] ?? null)));
    $disk = \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk'));
    if ($uploaded && $disk instanceof \Illuminate\Filesystem\LocalFilesystemAdapter && ! $disk->exists($uploaded)) {
        $uploaded = null;
    }
    $source = $uploaded ? $disk->url($uploaded) : ($photo ? asset("appliance-photos/{$photo}-300.webp") : null);
@endphp

@if($source)
    <img {{ $attributes->class(['appliance-photo--fallback' => !$uploaded]) }} src="{{ $source }}"
        @if(!$uploaded && $sizes)
            srcset="{{ asset("appliance-photos/{$photo}-96.webp") }} 96w, {{ asset("appliance-photos/{$photo}-150.webp") }} 150w, {{ $source }} 300w" sizes="{{ $sizes }}"
        @endif
        alt="" width="{{ $width }}" height="{{ $height }}" loading="{{ $loading }}" decoding="async">
@endif
