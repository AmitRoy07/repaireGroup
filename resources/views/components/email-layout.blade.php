@props(['heading', 'reference', 'template', 'kind'])
@php
    $content = app(\App\Services\SiteContent::class);
    $appearance = $content->pages()->get($template)?->copy ?? [];
    $background = preg_match('/^#[a-f0-9]{6}$/iD', $appearance['brand_background'] ?? '') ? $appearance['brand_background'] : '#1056c7';
    $foreground = preg_match('/^#[a-f0-9]{6}$/iD', $appearance['brand_foreground'] ?? '') ? $appearance['brand_foreground'] : '#ffffff';
    $alignment = ($appearance['email_alignment'] ?? '') === 'center' ? 'center' : 'left';
@endphp
<!doctype html>
<html lang="en">
<body style="margin:0;background:#f2f6fc;color:#102951;font:16px/1.55 Arial,sans-serif;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="20">
    <tr><td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;background:#fff;border:1px solid #dae4f0;border-radius:14px;text-align:{{ $alignment }};">
            <tr><td style="padding:20px 24px;background:{{ $background }};color:{{ $foreground }};font-size:20px;font-weight:bold;">{{ $content->copy($template, 'brand_label') }}</td></tr>
            <tr><td style="padding:24px;overflow-wrap:anywhere;">
                @foreach($content->layoutSections($template) as $section)
                    @switch($section['type'])
                        @case('heading')
                            <h1 style="margin:0 0 14px;font-size:23px;">{{ $heading }}</h1>
                            @break
                        @case('message')
                            {{ $slot }}
                            @break
                        @case('reference')
                            <p style="margin:18px 0;padding:12px 16px;background:#eef5ff;">{{ $content->copy($template, 'reference_label') }} <strong>{{ $reference }}</strong></p>
                            @break
                        @case('privacy')
                            <p style="margin:0;"><a href="{{ route('privacy-policy') }}" style="color:#1056c7;">{{ $content->copy($template, 'privacy_label') }}</a></p>
                            @break
                        @case('text')
                            @if(filled($section['heading'] ?? null))
                                <h2>{{ strtr($section['heading'], [':kind' => $kind, ':reference' => $reference]) }}</h2>
                            @endif
                            <p style="white-space:pre-line;">{{ strtr($section['body'], [':kind' => $kind, ':reference' => $reference]) }}</p>
                            @break
                    @endswitch
                @endforeach
            </td></tr>
        </table>
    </td></tr>
</table>
</body>
</html>
