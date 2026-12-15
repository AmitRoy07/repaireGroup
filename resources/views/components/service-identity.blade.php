@props(['service', 'category', 'showImage' => true])

<div class="service-identity">
    @if($showImage)
        <div class="service-identity__media" aria-hidden="true"><x-appliance-photo :slug="$category->slug" :image="$service->image ?: $category->image" :width="52" :height="52"/></div>
    @endif
    <div>
        <h3>{{ $service->name }}</h3>
        @if($description = $service->summary ?: $service->description)
            <p>{{ $description }}</p>
        @endif
    </div>
</div>
