<x-guest-layout>
    <div class="mb-6 space-y-1 text-center">
        <h1 class="text-2xl font-bold">{{ __('تسجيل الدخول') }}</h1>
        <p class="text-sm text-slate-500">{{ __('مرحباً بعودتك، سجّل دخولك لإدارة إعلاناتك') }}</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')"
                          required autofocus autocomplete="username" dir="ltr" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1" type="password" name="password"
                          required autocomplete="current-password" dir="ltr" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="inline-flex items-center gap-2">
            <input id="remember_me" type="checkbox" name="remember"
                   class="rounded border-slate-300 text-teal-700 shadow-sm focus:ring-teal-700">
            <span class="text-sm text-slate-600">{{ __('Remember me') }}</span>
        </label>

        <x-primary-button class="w-full">{{ __('Log in') }}</x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        {{ __('ليس لديك حساب؟') }}
        <a href="{{ route('register') }}" class="font-semibold text-teal-700 hover:underline">{{ __('أنشئ حساباً من هنا') }}</a>
    </p>
</x-guest-layout>