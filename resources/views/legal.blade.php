<x-layout :title="site_copy($page, 'title')">
    <article class="wrap blockspace">
        <div class="max-w-3xl">
            <h1 class="page-title">{{ site_copy($page, 'title') }}</h1>
            @foreach([1, 2, 3] as $section)
                <section class="mt-8">
                    <h2 class="text-xl font-semibold">{{ site_copy($page, "section_{$section}_heading") }}</h2>
                    <p class="mt-2 whitespace-pre-line">{{ site_copy($page, "section_{$section}_body") }}</p>
                </section>
            @endforeach
            <a class="btn mt-8" href="{{ url('/contact') }}">{{ site_copy('shared', 'contact_us') }}</a>
        </div>
    </article>
</x-layout>
