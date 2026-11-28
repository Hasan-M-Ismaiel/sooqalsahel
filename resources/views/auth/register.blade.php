<x-guest-layout>
    <div class="mb-6 space-y-1 text-center">
        <h1 class="text-2xl font-bold">{{ __('إنشاء حساب جديد') }}</h1>
        <p class="text-sm text-slate-500">{{ __('أنشئ حسابك لتبدأ بنشر إعلاناتك') }}</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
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
                required autocomplete="tel" dir="ltr" placeholder="+9639XXXXXXXX" />
            <p class="mt-1 text-xs text-slate-500">{{ __('بالصيغة الدولية بدون مسافات، وعليه سيتواصل معك المشترون.') }}</p>
            <x-input-error :messages="$errors->get('whatsapp')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="phone" :value="__('رقم الهاتف (اختياري)')" />
            <x-text-input id="phone" class="mt-1" type="text" name="phone" :value="old('phone')"
                autocomplete="off" dir="ltr" placeholder="0944123456" />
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

        <x-primary-button class="w-full">{{ __('Register') }}</x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        {{ __('لديك حساب بالفعل؟') }}
        <a href="{{ route('login') }}" class="font-semibold text-teal-700 hover:underline">{{ __('سجّل دخولك من هنا') }}</a>
    </p>
</x-guest-layout>