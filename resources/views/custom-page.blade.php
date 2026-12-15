<x-layout :title="$page->copy['title']">
    <article class="wrap blockspace">
        <h1 class="page-title">{{ $page->copy['title'] }}</h1>
        @if($image = app(\App\Services\SiteContent::class)->pageImage($page->key))
            <img src="{{ $image }}" alt="" class="mb-8 max-w-full rounded-lg">
        @endif
        @foreach($page->copy['sections'] as $section)
            <section class="mb-8">
                @if(filled($section['heading'] ?? null))
                    <h2>{{ $section['heading'] }}</h2>
                @endif
                <p class="whitespace-pre-line">{{ $section['body'] }}</p>
            </section>
        @endforeach
    </article>
</x-layout>
