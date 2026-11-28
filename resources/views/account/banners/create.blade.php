<x-site-layout :title="__('إضافة إعلان شركة')">
    <div class="mx-auto max-w-[800px] space-y-6 px-4 py-8">
        <h1 class="text-2xl font-bold">{{ __('إضافة إعلان شركة') }}</h1>
        @include('account.banners._form', [
            'action' => route('account.banners.store'),
            'banner' => null,
        ])
    </div>
</x-site-layout>