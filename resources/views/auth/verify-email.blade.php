@php
    $status = session('otp_status');
    $isSms = $channel === 'sms';
    $tsOn = \App\Rules\Turnstile::enabled();
    $showEmailBtn = ! $hasCode || $isSms;
    $showSmsBtn = $smsMasked && (! $hasCode || ! $isSms);
    $methodBtn = 'w-full rounded-lg border border-teal-700 px-4 py-2.5 font-semibold text-teal-700 hover:bg-teal-50 disabled:cursor-not-allowed disabled:opacity-60';
@endphp

<x-guest-layout>
    <div class="mb-6 space-y-2 text-center">
        <h1 class="text-2xl font-bold">{{ __('تأكيد حسابك') }}</h1>
        @if ($hasCode)
            <p class="text-sm leading-6 text-slate-600">
                {{ $isSms ? __('أرسلنا رمز تحقق من 6 أرقام برسالة SMS إلى رقمك:') : __('أرسلنا رمز تحقق من 6 أرقام إلى بريدك الإلكتروني:') }}
            </p>
            <p dir="ltr" class="font-bold">{{ $target }}</p>
        @else
            <p class="text-sm leading-6 text-slate-600">{{ __('اختر طريقة استلام رمز التحقق:') }}</p>
        @endif
    </div>

    @if ($status === 'sent')
        <div class="mb-4 rounded-lg bg-green-100 p-3 text-center text-sm font-semibold text-green-800">{{ $isSms ? __('تم إرسال رمز جديد برسالة SMS.') : __('تم إرسال رمز جديد إلى بريدك.') }}</div>
    @elseif ($status === 'cooldown')
        <div class="mb-4 rounded-lg bg-amber-100 p-3 text-center text-sm font-semibold">{{ __('انتظر قليلاً قبل طلب رمز جديد.') }}</div>
    @elseif ($status === 'limit')
        <div class="mb-4 rounded-lg bg-red-100 p-3 text-center text-sm font-semibold text-red-700">{{ __('وصلت للحد الأقصى من الرسائل، حاول لاحقاً.') }}</div>
    @elseif ($status === 'unavailable')
        <div class="mb-4 rounded-lg bg-red-100 p-3 text-center text-sm font-semibold text-red-700">{{ __('خدمة الرسائل النصية غير متاحة حالياً، يمكنك استخدام البريد الإلكتروني.') }}</div>
    @elseif ($status === 'failed')
        <div class="mb-4 rounded-lg bg-red-100 p-3 text-center text-sm font-semibold text-red-700">{{ __('تعذّر إرسال الرسالة حالياً، حاول مرة أخرى بعد قليل.') }}</div>
    @elseif (! $hasCode)
        <div class="mb-4 rounded-lg bg-amber-100 p-3 text-center text-sm font-semibold">{{ __('لا يوجد رمز فعّال. اضغط «إعادة إرسال الرمز» للحصول على رمز جديد.') }}</div>
    @endif

    @if ($hasCode)
        <form x-ref="form" method="POST" action="{{ route('verification.code') }}" class="space-y-5"
              x-data="{
                  digits: ['', '', '', '', '', ''],
                  get code() { return this.digits.join('') },
                  focus(i) { this.$refs['d' + i]?.focus() },
                  input(i, e) {
                      const raw = e.target.value.replace(/\D/g, '');
                      if (raw.length > 1) {
                          raw.slice(0, 6 - i).split('').forEach((c, k) => this.digits[i + k] = c);
                          e.target.value = this.digits[i];
                          this.focus(Math.min(i + raw.length, 5));
                      } else {
                          this.digits[i] = raw;
                          e.target.value = raw;
                          if (raw && i < 5) this.focus(i + 1);
                      }
                      if (this.code.length === 6) this.$nextTick(() => this.$refs.form.requestSubmit());
                  },
                  back(i) {
                      if (!this.digits[i] && i > 0) { this.digits[i - 1] = ''; this.focus(i - 1); }
                  }
              }">
            @csrf
            <input type="hidden" name="code" :value="code">

            <div dir="ltr" class="flex justify-center gap-2">
                @for ($i = 0; $i < 6; $i++)
                    <input type="text" inputmode="numeric" x-ref="d{{ $i }}"
                           :value="digits[{{ $i }}]"
                           @input="input({{ $i }}, $event)"
                           @keydown.backspace="back({{ $i }})"
                           @focus="$event.target.select()"
                           @if ($i === 0) autofocus autocomplete="one-time-code" @endif
                           class="h-12 w-10 rounded-[10px] border-slate-300 text-center text-xl font-bold focus:border-teal-700 focus:ring-teal-700 sm:h-14 sm:w-12 sm:text-2xl">
                @endfor
            </div>

            <x-input-error :messages="$errors->get('code')" class="text-center" />

            <x-primary-button class="w-full">{{ __('تأكيد الرمز') }}</x-primary-button>
        </form>
    @endif

    {{-- أزرار الإرسال: نموذج واحد وودجت واحد، وكل زر يحمل قناته --}}
    <form method="POST" action="{{ route('verification.send') }}" class="mt-5 space-y-4"
          x-data="{ wait: {{ (int) $wait }}, ts: @js($tsOn ? 'wait' : 'ok') }"
          x-init="if (window.__ts) ts = window.__ts; setInterval(() => { if (wait > 0) wait-- }, 1000)"
          @turnstile.window="ts = $event.detail"
          @submit="if (ts !== 'ok') $event.preventDefault()">
        @csrf

        @if ($hasCode)
            <div class="text-center">
                <button type="submit" name="channel" value="{{ $channel }}" :disabled="wait > 0 || ts !== 'ok'"
                        class="text-sm font-semibold text-teal-700 hover:underline disabled:cursor-not-allowed disabled:text-slate-400 disabled:no-underline">
                    <span x-show="wait <= 0">{{ __('إعادة إرسال الرمز') }}</span>
                    <span x-show="wait > 0" x-cloak>{{ __('إعادة الإرسال بعد') }} <span x-text="wait"></span> {{ __('ثانية') }}</span>
                </button>
            </div>
        @endif

        @if ($showEmailBtn || $showSmsBtn)
            <div class="space-y-3 rounded-xl bg-slate-50 p-4 text-center text-sm">
                <p class="text-slate-600">
                    @if ($hasCode)
                        {{ $isSms ? __('لم يصلك الرمز؟ جرّب البريد الإلكتروني بدلاً من الرسالة النصية.') : __('تفضّل التحقق برقم هاتفك؟') }}
                    @else
                        {{ __('اختر الطريقة المناسبة لك:') }}
                    @endif
                </p>

                @if ($showSmsBtn)
                    <button type="submit" name="channel" value="sms" :disabled="ts !== 'ok'" class="{{ $methodBtn }}">{{ __('أرسل الرمز برسالة SMS إلى :number', ['number' => $smsMasked]) }}</button>
                @endif

                @if ($showEmailBtn)
                    <button type="submit" name="channel" value="email" :disabled="ts !== 'ok'" class="{{ $methodBtn }}">{{ __('أرسل الرمز إلى بريدي الإلكتروني') }}</button>
                @endif
            </div>
        @endif

        @if ($tsOn)
            <x-turnstile />
        @endif
        <x-input-error :messages="$errors->get('cf-turnstile-response')" class="text-center" />
    </form>

    @if ($hasCode)
        <p class="mt-4 text-center text-xs leading-5 text-slate-500">
            {{ $isSms ? __('قد تتأخر الرسالة النصية دقيقة أو دقيقتين.') : __('قد تصل الرسالة خلال دقيقة. تفقّد مجلد الرسائل غير المرغوبة (Spam) إن لم تجدها.') }}
        </p>
    @endif

    <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
        @csrf
        <button type="submit" class="text-sm text-slate-500 hover:text-slate-900">{{ __('استخدم بريداً آخر (تسجيل الخروج)') }}</button>
    </form>
</x-guest-layout>