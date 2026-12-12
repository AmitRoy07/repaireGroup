<x-layout title="Request a visit">
<section class="wrap blockspace">
    <a href="/services/{{ $service->category->slug }}">← Change service</a>
    <h1 class="page-title">Request a visit</h1>
    <div class="booking">
        <aside class="card">
            <small>YOUR SERVICE</small>
            <strong>{{ $service->name }}</strong>
            <p>{{ $service->summary }}</p>
            <strong>{{ $service->starting_from ? 'From' : '' }} ₹{{ $service->amount() }}</strong>
            <p>@unless(app()->isProduction())Sample price · @endunless No online payment</p>
            <hr>
            <p>@if(app()->isProduction())Your preferred time is subject to phone confirmation.@else Use fictional details for this preview. Test requests are saved locally and won’t schedule a visit.@endif</p>
        </aside>
        <form id="visit" method="post" class="card grid md:grid-cols-2 gap-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            @if($errors->any())
                <div class="md:col-span-2" role="alert">Please check the highlighted fields. {{ $errors->first('token') }}</div>
            @endif
            <h2 class="md:col-span-2">Contact & location</h2>
            @foreach(['name'=>['Full name','name'], 'mobile'=>['10-digit mobile number','tel-national'], 'email'=>['Email (optional)','email'], 'pin'=>['6-digit PIN code','postal-code'], 'address'=>['Service address','street-address']] as $key=>[$label,$autocomplete])
                <label @class(['md:col-span-2'=>$key==='address'])>{{ $label }}
                    <input name="{{ $key }}" value="{{ old($key) }}" autocomplete="{{ $autocomplete }}"
                        type="{{ ['mobile'=>'tel','email'=>'email'][$key] ?? 'text' }}"
                        @if($key==='pin') inputmode="numeric" maxlength="6" pattern="[1-9][0-9]{5}" @endif
                        @if($key==='mobile') maxlength="10" pattern="[6-9][0-9]{9}" @endif
                        @required($key!=='email')>
                    @error($key)<span class="error">{{ $message }}</span>@enderror
                </label>
            @endforeach
            <h2 class="md:col-span-2">Preferred appointment</h2>
            <label class="md:col-span-2">Visit date
                <input type="date" name="date" data-today="{{ today()->toDateString() }}" min="{{ ($remaining ? today() : today()->addDay())->toDateString() }}" value="{{ old('date',($remaining ? today() : today()->addDay())->toDateString()) }}" required>
                @error('date')<span class="error">{{ $message }}</span>@enderror
            </label>
            <fieldset class="md:col-span-2">
                <legend>Time slot (IST)</legend>
                <div class="slots">
                    @foreach($slots as $hour=>$slot)
                        <label><input type="radio" name="slot" data-expired="{{ isset($remaining[$hour]) ? 0 : 1 }}" value="{{ $slot }}" @checked(old('slot')===$slot) required><span>{{ $slot }}</span></label>
                    @endforeach
                </div>
                @error('slot')<span class="error">{{ $message }}</span>@enderror
            </fieldset>
            <label class="md:col-span-2">Additional instructions (optional)
                <textarea name="instructions" maxlength="1000">{{ old('instructions') }}</textarea>
                @error('instructions')<span class="error">{{ $message }}</span>@enderror
            </label>
            <button class="btn md:col-span-2">Submit request →</button>
        </form>
    </div>
</section>
</x-layout>
