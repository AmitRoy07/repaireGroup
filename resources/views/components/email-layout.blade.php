@props(['heading', 'reference'])
<!doctype html>
<html lang="en">
<body style="margin:0;background:#f2f6fc;color:#102951;font:16px/1.55 Arial,sans-serif;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="20">
    <tr><td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;background:#fff;border:1px solid #dae4f0;border-radius:14px;text-align:left;">
            <tr><td style="padding:20px 24px;background:#1056c7;color:#fff;font-size:20px;font-weight:bold;">Repair Group</td></tr>
            <tr><td style="padding:24px;overflow-wrap:anywhere;">
                <h1 style="margin:0 0 14px;font-size:23px;">{{ $heading }}</h1>
                {{ $slot }}
                <p style="margin:18px 0;padding:12px 16px;background:#eef5ff;">Reference <strong>{{ $reference }}</strong></p>
                <p style="margin:0;"><a href="{{ route('privacy-policy') }}" style="color:#1056c7;">Privacy policy</a></p>
            </td></tr>
        </table>
    </td></tr>
</table>
</body>
</html>
