@props(['business'])

@if($business->technician_image)
    <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk'))->url($business->technician_image) }}" alt="{{ $business->technician_image_alt ?? '' }}" {{ $attributes }}>
@else
    <img src="{{ asset('service.webp') }}" alt="" {{ $attributes }}>
@endif
