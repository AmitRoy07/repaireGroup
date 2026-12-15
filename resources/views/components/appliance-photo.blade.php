@props(['slug', 'image' => null, 'width' => 480, 'height' => 320, 'loading' => 'lazy'])

@php
    $photo = match ($slug) {
        'office-ac' => 'ac',
        'ac', 'refrigerator', 'washing-machine', 'microwave', 'geyser', 'tv' => $slug,
        default => null,
    };
    $source = $image
        ? \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk'))->url($image)
        : ($photo ? asset("appliance-photos/{$photo}.jpg") : null);
@endphp

@if($source)
    <img {{ $attributes->class(['appliance-photo--fallback' => !$image]) }} src="{{ $source }}" alt="" width="{{ $width }}" height="{{ $height }}" loading="{{ $loading }}">
@endif
