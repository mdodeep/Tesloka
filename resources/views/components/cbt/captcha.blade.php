@props(['action' => 'submit'])
@php
    $captchaSvc = app(\App\Services\CaptchaService::class);
    $captchaCfg = $captchaSvc->getConfig();
@endphp

@if($captchaSvc->isActive())
    <div class="pt-1" data-tesloka-captcha-wrapper="1" data-provider="{{ $captchaCfg['provider'] }}">
        @if($captchaCfg['provider'] === 'turnstile')
            <div class="cf-turnstile" data-sitekey="{{ $captchaCfg['site_key'] }}" data-theme="light"></div>
            @once
                <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
            @endonce
        @elseif($captchaCfg['provider'] === 'recaptcha_v2')
            <div class="g-recaptcha" data-sitekey="{{ $captchaCfg['site_key'] }}"></div>
            @once
                <script src="https://www.google.com/recaptcha/api.js" async defer></script>
            @endonce
        @elseif($captchaCfg['provider'] === 'recaptcha_v3')
            <input type="hidden" name="g-recaptcha-response" value="" class="tesloka-recaptcha-v3-token" data-sitekey="{{ $captchaCfg['site_key'] }}" data-action="{{ $action }}">
            <p class="text-[11px] text-default-400 leading-relaxed">
                Dilindungi verifikasi keamanan otomatis Google reCAPTCHA v3.
            </p>
            @once
                <script src="https://www.google.com/recaptcha/api.js?render={{ urlencode($captchaCfg['site_key']) }}" async defer></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        document.querySelectorAll('.tesloka-recaptcha-v3-token').forEach(function (inputEl) {
                            const form = inputEl.closest('form');
                            if (!form || form.dataset.v3Bound === '1') return;
                            form.dataset.v3Bound = '1';
                            form.addEventListener('submit', function (e) {
                                if (inputEl.value && inputEl.dataset.ready === '1') return;
                                if (typeof grecaptcha === 'undefined') return;
                                e.preventDefault();
                                const siteKey = inputEl.dataset.sitekey;
                                const actionName = inputEl.dataset.action || 'submit';
                                grecaptcha.ready(function () {
                                    grecaptcha.execute(siteKey, { action: actionName }).then(function (token) {
                                        inputEl.value = token;
                                        inputEl.dataset.ready = '1';
                                        HTMLFormElement.prototype.submit.call(form);
                                    });
                                });
                            });
                        });
                    });
                </script>
            @endonce
        @endif

        @error('captcha')
            <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
        @enderror
    </div>
@endif
