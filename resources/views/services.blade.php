<x-layout :title="$category->name">
<section class="wrap blockspace">
    <div aria-label="Breadcrumb"><a href="/">Home</a> / <a href="/services">All services</a> / {{ $category->name }}</div>
    <div class="service-heading">
    <div>
    <h1 class="page-title">{{ $category->name }}</h1>
    <p>{{ $category->summary }} @unless(app()->isProduction())· Sample prices @endunless</p>
    @if($category->description)<p>{{ $category->description }}</p>@endif
    </div>
    @if($category->banner || $category->image)
    <img src="/storage/{{ $category->banner ?: $category->image }}" alt="{{ $category->name }}">
    @else
    <svg width="48" height="48" aria-hidden="true"><use href="/icons.svg#{{ $category->slug }}"/></svg>
    @endif
    </div>
    @forelse($services as $s)
        <article class="card service flex flex-wrap items-center justify-between gap-4 mb-4">
            <div>@if($s->image)<img loading="lazy" src="/storage/{{ $s->image }}" width="80" height="80" alt="">@endif<strong>{{ $s->name }}</strong>{{ $s->description ?? $s->summary }}
            @foreach(['inclusions'=>'Included','exclusions'=>'Excluded','warranty'=>'Warranty'] as $key=>$label)
                @if($s->$key)<details><summary>{{ $label }}</summary><p>{{ $s->$key }}</p></details>@endif
            @endforeach
            </div>
            <div class="flex items-center gap-5 flex-wrap">
                <span>{{ $s->starting_from ? 'From' : '' }}
                    @if($s->offer_price !== null)<del>₹{{ $s->price }}</del>@endif
                    <b>₹{{ $s->amount() }}</b>
                </span>
                <a class="btn" href="/book/{{ $s->id }}" aria-label="Book {{ $s->name }}">Book now →</a>
            </div>
        </article>
    @empty <p>No services available.</p>
    @endforelse
    @foreach($questions as $faq)
        <details><summary>{{ $faq->question }}</summary><p>{{ $faq->answer }}</p></details>
    @endforeach
    <a href="/contact">Ask about this service →</a>
</section>
</x-layout>
