<x-layout :title="$category->name">
<x-cms-layout page="services">
<x-slot:banner>
<x-page-banner :title="$category->name">
    <x-slot:breadcrumb>
        <nav aria-label="{{ site_copy('services', 'breadcrumb') }}">
            <a href="/">{{ site_copy('services', 'home') }}</a> / <a href="/services">{{ site_copy('services', 'all_services') }}</a>
        </nav>
    </x-slot:breadcrumb>
    <p>{{ $category->summary }}</p>
    @if($category->description)<p>{{ $category->description }}</p>@endif
    <x-slot:media>
        <x-appliance-photo :slug="$category->slug" :image="$category->banner ?: $category->image" loading="eager"/>
    </x-slot:media>
</x-page-banner>
</x-slot>
<x-slot:results>
<section class="wrap blockspace service-results">
<x-cms-layout page="services" group="results">
<x-slot:information>
    <aside class="service-results__aside">
        <x-technician-photo :business="$business" loading="lazy" width="480" height="320"/>
        @php($inclusions = $services->pluck('inclusions')->filter()->unique())
        @if($inclusions->isNotEmpty())
            <div>
                <h2>{{ site_copy('services', 'included') }}</h2>
                <ul class="service-inclusions">
                    @foreach($inclusions as $inclusion)
                        <li>{{ $inclusion }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <a href="/contact">{{ site_copy('services', 'ask_about_this_service') }}</a>
    </aside>
</x-slot>
<x-slot:prices>
    <div class="service-results__list">
    <h2>{{ site_copy('services', 'service_pricing') }}</h2>
    @forelse($services as $s)
        <article class="service service-rate">
            <div>
            <x-service-identity :service="$s" :category="$category"/>
            @if($s->summary && $s->description && $s->summary !== $s->description)
                <p class="service-rate__description">{{ $s->description }}</p>
            @endif
            @foreach(['inclusions'=>site_copy('services', 'included'),'exclusions'=>site_copy('services', 'excluded'),'warranty'=>site_copy('services', 'warranty')] as $key=>$label)
                @if($s->$key)<details><summary>{{ $label }}</summary><p>{{ $s->$key }}</p></details>@endif
            @endforeach
            </div>
            <div class="service-rate__action">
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
</x-slot>
</x-cms-layout>
</section>
</x-slot>
</x-cms-layout>
</x-layout>
