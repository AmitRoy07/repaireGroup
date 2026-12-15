<x-layout :title="site_copy('amc', 'browser_title')">
<x-cms-layout page="amc">
<x-slot:amc>
<section class="wrap blockspace business">
<x-cms-layout page="amc" group="amc">
<x-slot:details>
    <div><small>{{ site_copy('amc', 'maintenance_plans') }}</small>
        <h1 class="page-title">{{ site_copy('amc', 'plan_your_appliance_maintenance') }}</h1>
        <p>{{ site_copy('amc', 'for_a_home_an_copy_3') }}</p>
        <h2>{{ site_copy('amc', 'annual_maintenance_contract') }}</h2>
        <p>{{ site_copy('amc', 'an_amc_sets_out_copy_4') }}</p>
        <h2>{{ site_copy('amc', 'comprehensive_cover') }}</h2>
        <p>{{ site_copy('amc', 'a_camc_can_also_copy_5') }}</p>
        <p>{{ site_copy('amc', 'include_appliance_types_quantities_copy_5') }}</p>
    </div>
</x-slot>
<x-slot:enquiry>
    <x-enquiry type="amc"/>
</x-slot>
<x-slot:plans>
    @foreach($plans as $plan)
        <article>
            <h2>{{ $plan->name }}</h2>
            <p>{{ $plan->description }}</p>
            @if($plan->price !== null)
                <p>₹{{ number_format((float) $plan->price, 2) }}</p>
            @endif
        </article>
    @endforeach
</x-slot>
</x-cms-layout>
</section>
</x-slot>
</x-cms-layout>
</x-layout>
