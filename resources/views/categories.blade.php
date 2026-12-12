<x-layout :title="site_copy('categories', 'browser_title')">
<section class="wrap blockspace" id="services">
    <h1 class="sr-only">{{ site_copy('categories', 'all_appliance_services') }}</h1>
    <x-catalogue :categories="$categories"/>
</section>
</x-layout>
