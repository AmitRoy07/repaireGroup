<x-layout :title="site_copy('categories', 'browser_title')">
<x-cms-layout page="categories">
<x-slot:banner>
    <x-page-banner :title="site_copy('categories', 'all_appliance_services')">
        <x-slot:breadcrumb>
            <a href="/">{{ site_copy('services', 'home') }}</a> <span aria-hidden="true">›</span> {{ site_copy('shared', 'services') }}
        </x-slot:breadcrumb>
        <p>{{ site_copy('categories', 'choose_appliance') }}</p>
        <x-slot:media><x-technician-photo :business="$business" width="480" height="230"/></x-slot:media>
    </x-page-banner>
</x-slot>
<x-slot:catalogue>
    <section class="wrap blockspace category-selection" id="services">
        <x-catalogue :categories="$categories" selection/>
    </section>
</x-slot>
</x-cms-layout>
</x-layout>
