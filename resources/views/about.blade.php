<x-layout :title="site_copy('about', 'browser_title')">
<x-cms-layout page="about">
<x-slot:about>
<section class="wrap blockspace business">
<x-cms-layout page="about" group="about">
<x-slot:details>
    <div>
        <small>{{ site_copy('about', 'about_repair_group') }}</small>
        <h1 class="page-title">{{ site_copy('about', 'appliance_care_for_homes_and_workplaces') }}</h1>
        <p>{{ site_copy('about', 'repair_group_brings_home_copy_3') }}</p>
        <h2>{{ site_copy('about', 'our_approach') }}</h2>
        <p>{{ site_copy('about', 'choose_the_work_you_copy_4') }}</p>
        <h2>{{ site_copy('about', 'our_purpose') }}</h2>
        <p>{{ site_copy('about', 'we_aim_to_make_copy_5') }}</p>
        <a class="btn" href="/contact">{{ site_copy('about', 'contact_us') }}</a>
    </div>
</x-slot>
<x-slot:image>
    <img src="{{ app(\App\Services\SiteContent::class)->pageImage('about') ?? asset('appliances.svg') }}" width="560" height="400" alt="{{ site_copy('about', 'image_description') }}">
</x-slot>
</x-cms-layout>
</section>
</x-slot>
</x-cms-layout>
</x-layout>
