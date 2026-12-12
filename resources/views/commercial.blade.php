<x-layout :title="site_copy('commercial', 'browser_title')">
<section class="wrap blockspace business">
    <div><small>{{ site_copy('commercial', 'commercial_services') }}</small>
        <h1 class="page-title">{{ site_copy('commercial', 'cooling_for_workplaces_and_institutions') }}</h1>
        <p>{{ site_copy('commercial', 'request_an_inspection_for_copy_3') }}</p>
        @if($officeAvailable)
        <a class="btn" href="/services/office-ac">{{ site_copy('commercial', 'office_ac_services') }}</a>
        @endif
        <h2>{{ site_copy('commercial', 'hvac_and_vrf_vrv_systems') }}</h2>
        <p>{{ site_copy('commercial', 'for_multi_zone_cooling_copy_5') }}</p>
        <h2>{{ site_copy('commercial', 'facilities_and_tenders') }}</h2>
        <p>{{ site_copy('commercial', 'for_institutional_maintenance_and_copy_6') }}</p>
    </div>
    <x-enquiry type="commercial"/>
</section>
</x-layout>
