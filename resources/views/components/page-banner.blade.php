@props(['title'])

<section class="page-banner">
    <div class="wrap page-banner__inner">
        <div>
            {{ $breadcrumb ?? '' }}
            <h1>{{ $title }}</h1>
            {{ $slot }}
        </div>
        @isset($media)
            <div class="page-banner__media">{{ $media }}</div>
        @endisset
    </div>
</section>
