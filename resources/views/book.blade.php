<x-layout :title="site_copy('book', 'browser_title')">
<x-cms-layout page="book">
<x-slot:banner>
<x-page-banner :title="site_copy('book', 'request_a_visit')">
    <x-slot:breadcrumb>
        <a href="/services/{{ $service->category->slug }}">{{ site_copy('book', 'change_service') }}</a>
    </x-slot:breadcrumb>
    <p>{{ site_copy('book', 'booking_note') }}</p>
    <x-slot:media>
        <x-appliance-photo :slug="$service->category->slug" :image="$service->image ?: $service->category->image" loading="eager"/>
    </x-slot:media>
</x-page-banner>
</x-slot>
<x-slot:booking>
<section class="wrap blockspace">
    <div class="booking">
<x-cms-layout page="book" group="booking">
<x-slot:summary>
        <aside class="card">
            <small>{{ site_copy('book', 'your_service') }}</small>
            <div class="booking-service-photo">
                <x-appliance-photo :slug="$service->category->slug" :image="$service->image ?: $service->category->image" :width="480" :height="260"/>
            </div>
            <x-service-identity :service="$service" :category="$service->category" :show-image="false"/>
            <p class="selected-service-price">{{ $service->starting_from ? site_copy('shared', 'from') : '' }} ₹{{ $service->amount() }}</p>
            @if($service->inclusions)
                <h3>{{ site_copy('services', 'included') }}</h3>
                <p>{{ $service->inclusions }}</p>
            @endif
            <p>@unless(app()->isProduction()){{ site_copy('book', 'sample_price') }}  @endunless {{ site_copy('book', 'no_online_payment') }} </p>
            <hr>
            <p>@if(app()->isProduction()){{ site_copy('book', 'booking_note') }} @else {{ site_copy('book', 'preview_note') }} @endif</p>
        </aside>
</x-slot>
<x-slot:form>
        <form id="visit" method="post" data-pending="Sending your booking request…" class="card grid md:grid-cols-2 gap-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            @if($errors->any())
                <div class="md:col-span-2" role="alert">{{ site_copy('book', 'check_fields') }}  {{ $errors->first('token') }}</div>
            @endif
            <h2 class="md:col-span-2">{{ site_copy('book', 'contact_location') }}</h2>
            @foreach(['name'=>[site_copy('book', 'form_name'),'name'], 'mobile'=>[site_copy('book', 'form_tel_national'),'tel-national'], 'email'=>[site_copy('book', 'form_email'),'email'], 'pin'=>[site_copy('book', 'form_postal_code'),'postal-code'], 'address'=>[site_copy('book', 'form_street_address'),'street-address']] as $key=>[$label,$autocomplete])
                <label @class(['md:col-span-2'=>$key==='address'])>{{ $label }}
                    <input name="{{ $key }}" value="{{ old($key) }}" autocomplete="{{ $autocomplete }}"
                        type="{{ ['mobile'=>'tel','email'=>'email'][$key] ?? 'text' }}"
                        @if($key==='pin') inputmode="numeric" maxlength="6" pattern="[1-9][0-9]{5}" @endif
                        @if($key==='mobile') maxlength="10" pattern="[6-9][0-9]{9}" @endif
                        @required($key!=='email')>
                    @error($key)<span class="error">{{ $message }}</span>@enderror
                </label>
            @endforeach
            <h2 class="md:col-span-2">{{ site_copy('book', 'preferred_appointment') }}</h2>
            <label class="md:col-span-2">{{ site_copy('book', 'visit_date') }}
                <input type="date" name="date" data-today="{{ today()->toDateString() }}" min="{{ ($remaining ? today() : today()->addDay())->toDateString() }}" value="{{ old('date',($remaining ? today() : today()->addDay())->toDateString()) }}" required>
                @error('date')<span class="error">{{ $message }}</span>@enderror
            </label>
            <fieldset class="md:col-span-2">
                <legend>{{ site_copy('book', 'time_slot_ist') }}</legend>
                <div class="slots">
                    @foreach($slots as $hour=>$slot)
                        <label><input type="radio" name="slot" data-expired="{{ isset($remaining[$hour]) ? 0 : 1 }}" value="{{ $slot }}" @checked(old('slot')===$slot) required><span>{{ $slot }}</span></label>
                    @endforeach
                </div>
                @error('slot')<span class="error">{{ $message }}</span>@enderror
            </fieldset>
            <label class="md:col-span-2">{{ site_copy('book', 'additional_instructions') }}
                <textarea name="instructions" maxlength="1000">{{ old('instructions') }}</textarea>
                @error('instructions')<span class="error">{{ $message }}</span>@enderror
            </label>
            <button class="btn md:col-span-2">{{ site_copy('book', 'submit_request') }}</button>
        </form>
</x-slot>
</x-cms-layout>
    </div>
</section>
</x-slot>
</x-cms-layout>
</x-layout>
