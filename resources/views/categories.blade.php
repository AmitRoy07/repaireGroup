<x-layout :title="site_copy('categories', 'browser_title')">
    <x-page-banner :title="site_copy('categories', 'all_appliance_services')">
        <x-slot:media><img src="/service.webp" alt="" width="480" height="230"></x-slot:media>
    </x-page-banner>
    <section class="wrap blockspace category-selection" id="services">
        <x-catalogue :categories="$categories" selection/>
    </section>
</x-layout>
