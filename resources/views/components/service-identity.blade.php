@props(['service', 'category'])

<div class="service-identity">
    <div class="service-identity__media" aria-hidden="true">
        @if($image = $service->image ?: $category->image)
            <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk'))->url($image) }}" alt="" width="52" height="52" loading="lazy">
        @else
            <x-appliance-icon :slug="$category->slug"/>
        @endif
    </div>
    <div>
        <h3>{{ $service->name }}</h3>
        @if($description = $service->summary ?: $service->description)
            <p>{{ $description }}</p>
        @endif
    </div>
</div>
