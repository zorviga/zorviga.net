@php
    $siteKey = config('services.turnstile.site_key');
@endphp

@if (filled($siteKey))
    <div style="margin: 14px 0;">
        <div class="cf-turnstile" data-sitekey="{{ $siteKey }}" data-theme="light"></div>
    </div>

    @once
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endonce
@endif
