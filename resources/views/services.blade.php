<x-layout :title="$category->name">
<x-page-banner :title="$category->name">
    <x-slot:breadcrumb>
        <nav aria-label="{{ site_copy('services', 'breadcrumb') }}">
            <a href="/">{{ site_copy('services', 'home') }}</a> / <a href="/services">{{ site_copy('services', 'all_services') }}</a>
        </nav>
    </x-slot:breadcrumb>
    <p>{{ $category->summary }}</p>
    @if($category->description)<p>{{ $category->description }}</p>@endif
    <x-slot:media>
        @if($category->banner || $category->image)
            <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk'))->url($category->banner ?: $category->image) }}" alt="">
        @else
            <x-appliance-icon :slug="$category->slug"/>
        @endif
    </x-slot:media>
</x-page-banner>
<section class="wrap blockspace service-results">
    <aside class="service-results__aside">
        <img src="/service.webp" alt="" loading="lazy" width="480" height="320">
        @foreach($questions as $faq)
            <details><summary>{{ $faq->question }}</summary><p>{{ $faq->answer }}</p></details>
        @endforeach
        <a href="/contact">{{ site_copy('services', 'ask_about_this_service') }}</a>
    </aside>
    <div class="service-results__list">
    @forelse($services as $s)
        <article class="card service flex flex-wrap items-center justify-between gap-4 mb-4">
            <div>@if($s->image)<img loading="lazy" src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk'))->url($s->image) }}" width="80" height="80" alt="">@endif<strong>{{ $s->name }}</strong>{{ $s->description ?? $s->summary }}
            @foreach(['inclusions'=>site_copy('services', 'included'),'exclusions'=>site_copy('services', 'excluded'),'warranty'=>site_copy('services', 'warranty')] as $key=>$label)
                @if($s->$key)<details><summary>{{ $label }}</summary><p>{{ $s->$key }}</p></details>@endif
            @endforeach
            </div>
            <div class="flex items-center gap-5 flex-wrap">
                <span>{{ $s->starting_from ? site_copy('shared', 'from') : '' }}
                    @if($s->offer_price !== null)<del>₹{{ $s->price }}</del>@endif
                    <b>₹{{ $s->amount() }}</b>
                </span>
                <a class="btn" href="/book/{{ $s->id }}">{{ site_copy('services', 'book_now') }} <span class="sr-only">{{ $s->name }}</span></a>
            </div>
        </article>
    @empty <p>{{ site_copy('services', 'no_services_available') }}</p>
    @endforelse
    </div>
</section>
</x-layout>
