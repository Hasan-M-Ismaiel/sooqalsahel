<x-guest-layout>
    <div class="mb-6 space-y-2 text-center">
        <h1 class="text-2xl font-bold">{{ __('تأكيد البريد الإلكتروني') }}</h1>
        <p class="text-sm leading-6 text-slate-600">{{ __('أرسلنا رمز تحقق من 6 أرقام إلى بريدك الإلكتروني:') }}</p>
        <p dir="ltr" class="font-bold">{{ $maskedEmail }}</p>
    </div>

    @php $status = session('otp_status'); @endphp
    @if ($status === 'sent')
    <div class="mb-4 rounded-lg bg-green-100 p-3 text-center text-sm font-semibold text-green-800">{{ __('تم إرسال رمز جديد إلى بريدك.') }}</div>
    @elseif ($status === 'cooldown')
    <div class="mb-4 rounded-lg bg-amber-100 p-3 text-center text-sm font-semibold">{{ __('انتظر قليلاً قبل طلب رمز جديد.') }}</div>
    @elseif ($status === 'limit')
    <div class="mb-4 rounded-lg bg-red-100 p-3 text-center text-sm font-semibold text-red-700">{{ __('وصلت للحد الأقصى من الرسائل، حاول بعد ساعة.') }}</div>
    @elseif ($status === 'failed')
    <div class="mb-4 rounded-lg bg-red-100 p-3 text-center text-sm font-semibold text-red-700">{{ __('تعذّر إرسال الرسالة حالياً، حاول مرة أخرى بعد قليل.') }}</div>
    @elseif (! $hasCode)
    <div class="mb-4 rounded-lg bg-amber-100 p-3 text-center text-sm font-semibold">{{ __('لا يوجد رمز فعّال. اضغط «إعادة إرسال الرمز» للحصول على رمز جديد.') }}</div>
    @endif

    <form x-ref="form" method="POST" action="{{ route('verification.code') }}" class="space-y-5"
        x-data="{
              digits: ['', '', '', '', '', ''],
              get code() { return this.digits.join('') },
              focus(i) { this.$refs['d' + i]?.focus() },
              input(i, e) {
                  const raw = e.target.value.replace(/\D/g, '');
                  if (raw.length > 1) {
                      // لصق أو تعبئة تلقائية من الجهاز: وزّع الأرقام ابتداءً من هذه الخانة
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
                @if ($i===0) autofocus autocomplete="one-time-code" @endif
                class="h-12 w-10 rounded-[10px] border-slate-300 text-center text-xl font-bold focus:border-teal-700 focus:ring-teal-700 sm:h-14 sm:w-12 sm:text-2xl">
                @endfor
        </div>

        <x-input-error :messages="$errors->get('code')" class="text-center" />

        <x-primary-button class="w-full">{{ __('تأكيد الرمز') }}</x-primary-button>
    </form>

    <form method="POST" action="{{ route('verification.send') }}" class="mt-5 text-center"
        x-data="{ wait: {{ (int) $wait }} }"
        x-init="setInterval(() => { if (wait > 0) wait-- }, 1000)">
        @csrf
        <button type="submit" :disabled="wait > 0"
            class="text-sm font-semibold text-teal-700 hover:underline disabled:cursor-not-allowed disabled:text-slate-400 disabled:no-underline">
            <span x-show="wait <= 0">{{ __('إعادة إرسال الرمز') }}</span>
            <span x-show="wait > 0" x-cloak>{{ __('إعادة الإرسال بعد') }} <span x-text="wait"></span> {{ __('ثانية') }}</span>
        </button>
    </form>

    <p class="mt-4 text-center text-xs leading-5 text-slate-500">{{ __('قد تصل الرسالة خلال دقيقة. تفقّد مجلد الرسائل غير المرغوبة (Spam) إن لم تجدها.') }}</p>

    <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
        @csrf
        <button type="submit" class="text-sm text-slate-500 hover:text-slate-900">{{ __('استخدم بريداً آخر (تسجيل الخروج)') }}</button>
    </form>
</x-guest-layout>