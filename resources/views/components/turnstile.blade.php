@if (\App\Rules\Turnstile::enabled())
    @once
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        <script>
            window.turnstileOk = () => { window.__ts = 'ok'; window.dispatchEvent(new CustomEvent('turnstile', { detail: 'ok' })); };
            window.turnstileWait = () => { window.__ts = 'wait'; window.dispatchEvent(new CustomEvent('turnstile', { detail: 'wait' })); };
            window.turnstileError = () => { window.__ts = 'error'; window.dispatchEvent(new CustomEvent('turnstile', { detail: 'error' })); };
        </script>
    @endonce

    <div x-data="{ t: window.__ts || 'wait' }"
         @turnstile.window="t = $event.detail"
         x-init="setTimeout(() => { if (t === 'wait') t = 'slow' }, 12000)">
        <div class="flex justify-center">
            <div class="cf-turnstile"
                 data-sitekey="{{ config('turnstile.site_key') }}"
                 data-appearance="interaction-only"
                 data-size="compact"
                 data-theme="light"
                 data-language="{{ app()->getLocale() === 'ar' ? 'ar-eg' : 'en' }}"
                 data-callback="turnstileOk"
                 data-expired-callback="turnstileWait"
                 data-error-callback="turnstileError"></div>
        </div>

        <p x-show="t === 'wait'" class="text-center text-xs text-slate-500">{{ __('جارٍ التحقق الأمني...') }}</p>
        <p x-show="t === 'slow'" x-cloak class="text-center text-xs text-amber-700">{{ __('التحقق الأمني يأخذ وقتاً أطول من المعتاد. تأكد من اتصالك أو أعد تحميل الصفحة.') }}</p>
        <p x-show="t === 'error'" x-cloak class="text-center text-xs text-red-700">{{ __('تعذّر التحقق الأمني. أعد تحميل الصفحة وحاول مرة أخرى.') }}</p>
    </div>
@endif