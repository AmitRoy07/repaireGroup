@props(['type'])
<section id="enquiry" class="card">
    <small>{{ site_copy('shared', 'enquiry_heading_'.$type) }}</small>
    @if(session('received'))
        <div class="enquiry-success">
            <h2 role="status">{{ site_copy('shared', 'enquiry_received') }}</h2>
            <p>@if(app()->isProduction()){{ site_copy('shared', 'enquiry_success') }} @else {{ site_copy('shared', 'enquiry_preview_success') }} @endif</p>
            <a class="btn" href="/">{{ site_copy('shared', 'back_to_home') }}</a>
        </div>
    @else
        <h2>{{ site_copy('shared', 'tell_us_what_you_need') }}</h2>
        @unless(app()->isProduction())<p>{{ site_copy('shared', 'local_preview_please_use_fictional_details') }}</p>@endunless
        <form method="post" data-pending="Sending your enquiry…" action="/enquiries/{{ $type }}" class="grid gap-4">
            @csrf
            @foreach(['name'=>site_copy('shared', 'form_full'),'mobile'=>site_copy('shared', 'form_10_digit'),'email'=>site_copy('shared', 'form_email'),'company'=>site_copy('shared', 'form_organisation')] as $key=>$label)
                @continue($type==='contact' && $key==='company')
                <label>{{ $label }}
                    <input type="{{ ['email'=>'email','mobile'=>'tel'][$key] ?? 'text' }}" name="{{ $key }}" value="{{ old($key) }}"
                        @required(in_array($key,['name','mobile'])) @if($key==='mobile') pattern="[6-9][0-9]{9}" maxlength="10" @endif>
                    @error($key)<span class="error" role="alert">{{ $message }}</span>@enderror
                </label>
            @endforeach
            <label>{{ site_copy('shared', 'message') }}
                <textarea name="message" rows="4" required maxlength="2000">{{ old('message') }}</textarea>
                @error('message')<span class="error" role="alert">{{ $message }}</span>@enderror
            </label>
            <button class="btn">{{ site_copy('shared', 'send_enquiry') }}</button>
        </form>
    @endif
</section>
