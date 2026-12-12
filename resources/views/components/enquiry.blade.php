@props(['type'])
<section id="enquiry" class="card">
    <small>{{ $type === 'amc' ? 'MAINTENANCE' : strtoupper($type) }} ENQUIRY</small>
    @if(session('received'))
        <h2 role="status">Enquiry received</h2>
        <p>@if(app()->isProduction())Thank you. Your enquiry has been recorded for review.@else Your test enquiry was saved locally. No message was sent to the business.@endif</p>
        <a class="btn" href="/">Back to home</a>
    @else
        <h2>Tell us what you need</h2>
        @unless(app()->isProduction())<p>Local preview · Please use fictional details.</p>@endunless
        <form method="post" action="/enquiries/{{ $type }}" class="grid gap-4">
            @csrf
            @foreach(['name'=>'Full name','mobile'=>'10-digit mobile number','email'=>'Email (optional)','company'=>'Organisation (optional)'] as $key=>$label)
                @continue($type==='contact' && $key==='company')
                <label>{{ $label }}
                    <input type="{{ ['email'=>'email','mobile'=>'tel'][$key] ?? 'text' }}" name="{{ $key }}" value="{{ old($key) }}"
                        @required(in_array($key,['name','mobile'])) @if($key==='mobile') pattern="[6-9][0-9]{9}" maxlength="10" @endif>
                    @error($key)<span class="error" role="alert">{{ $message }}</span>@enderror
                </label>
            @endforeach
            <label>Message
                <textarea name="message" rows="4" required maxlength="2000">{{ old('message') }}</textarea>
                @error('message')<span class="error" role="alert">{{ $message }}</span>@enderror
            </label>
            <button class="btn">Send enquiry →</button>
        </form>
    @endif
</section>
