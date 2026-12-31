@php
$smsEnabled = (bool) config('sms.enabled');
$tsOn = \App\Rules\Turnstile::enabled();
@endphp


@php $smsEnabled = (bool) config('sms.enabled'); @endphp

<x-guest-layout>
    <div class="mb-6 space-y-1 text-center">
        <h1 class="text-2xl font-bold">{{ __('إنشاء حساب جديد') }}</h1>
        <p class="text-sm text-slate-500">{{ __('أنشئ حسابك لتبدأ بنشر إعلاناتك') }}</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5"
        x-data="{
              whatsapp: @js(old('whatsapp', '')),
              phone: @js(old('phone', '')),
              via: @js(old('verify_via', '')),
              syr(v) {
                  let d = (v || '').replace(/[٠-٩]/g, c => '٠١٢٣٤٥٦٧٨٩'.indexOf(c)).replace(/\D/g, '');
                  if (d.startsWith('00')) d = d.slice(2);
                  else if (d.startsWith('0')) d = '963' + d.slice(1);
                  else if (/^9\d{8}$/.test(d)) d = '963' + d;
                  return /^9639\d{8}$/.test(d) ? d : null;
              },
              get smsNumber() { return this.syr(this.whatsapp) || this.syr(this.phone) },
              get smsMasked() {
                  const n = this.smsNumber;
                  if (!n) return '';
                  const l = '0' + n.slice(3);
                  return l.slice(0, 4) + ' ••• ' + l.slice(-3);
              },
              ts: @js($tsOn ? 'wait' : 'ok'),
init() {
    if (window.__ts) this.ts = window.__ts;
    this.$watch('smsNumber', n => { if (!n && this.via === 'sms') this.via = '' });
}
          }"
        @turnstile.window="ts = $event.detail"
        @submit="if (ts !== 'ok') $event.preventDefault()">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="mt-1" type="text" name="name" :value="old('name')"
                required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')"
                required autocomplete="username" dir="ltr" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="whatsapp" :value="__('رقم واتساب')" />
            <x-text-input id="whatsapp" class="mt-1" type="text" name="whatsapp" :value="old('whatsapp')"
                x-model="whatsapp" required autocomplete="tel" dir="ltr" placeholder="+9639XXXXXXXX" />
            <p class="mt-1 text-xs text-slate-500">{{ __('بالصيغة الدولية بدون مسافات، وعليه سيتواصل معك المشترون.') }}</p>
            <x-input-error :messages="$errors->get('whatsapp')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="phone" :value="__('رقم الهاتف (اختياري)')" />
            <x-text-input id="phone" class="mt-1" type="text" name="phone" :value="old('phone')"
                x-model="phone" autocomplete="off" dir="ltr" placeholder="0944123456" />
            <p class="mt-1 text-xs text-slate-500">{{ __('لاستقبال المكالمات. إن تركته فارغاً لن يظهر زر اتصال في إعلاناتك.') }}</p>
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1" type="password" name="password"
                required autocomplete="new-password" dir="ltr" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="mt-1" type="password" name="password_confirmation"
                required autocomplete="new-password" dir="ltr" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- طريقة التحقق --}}
        @if ($smsEnabled)
        <fieldset class="space-y-3">
            <legend class="block text-sm font-semibold text-slate-700">{{ __('كيف تريد تأكيد حسابك؟') }}</legend>

            <label class="flex gap-3 rounded-xl border p-4"
                :class="[via === 'sms' ? 'border-teal-700 bg-teal-50' : 'border-slate-200', smsNumber ? 'cursor-pointer' : 'cursor-not-allowed opacity-60']">
                <input type="radio" name="verify_via" value="sms" x-model="via" :disabled="!smsNumber"
                    class="mt-1 text-teal-700 focus:ring-teal-700">
                <span class="text-sm leading-6">
                    <strong>{{ __('رسالة نصية (SMS)') }}</strong><br>
                    <span x-show="smsNumber" x-cloak>{{ __('نرسل الرمز إلى رقمك:') }} <span dir="ltr" class="font-semibold" x-text="smsMasked"></span></span>
                    <span x-show="!smsNumber" class="text-slate-500">{{ __('متاحة فقط لأرقام الجوال السورية. اكتب رقماً سورياً في خانة واتساب أو الهاتف.') }}</span>
                </span>
            </label>

            <label class="flex cursor-pointer gap-3 rounded-xl border p-4"
                :class="via === 'email' ? 'border-teal-700 bg-teal-50' : 'border-slate-200'">
                <input type="radio" name="verify_via" value="email" x-model="via"
                    class="mt-1 text-teal-700 focus:ring-teal-700">
                <span class="text-sm leading-6">
                    <strong>{{ __('البريد الإلكتروني') }}</strong><br>
                    {{ __('نرسل الرمز إلى بريدك الإلكتروني.') }}
                </span>
            </label>

            <x-input-error :messages="$errors->get('verify_via')" />
        </fieldset>
        @else
        <input type="hidden" name="verify_via" value="email">
        @endif

        @if ($tsOn)
        <x-turnstile />
        <x-input-error :messages="$errors->get('cf-turnstile-response')" class="text-center" />
        @endif

        <x-primary-button class="w-full disabled:cursor-not-allowed" x-bind:disabled="ts !== 'ok'">{{ __('Register') }}</x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        {{ __('لديك حساب بالفعل؟') }}
        <a href="{{ route('login') }}" class="font-semibold text-teal-700 hover:underline">{{ __('سجّل دخولك من هنا') }}</a>
    </p>
</x-guest-layout>