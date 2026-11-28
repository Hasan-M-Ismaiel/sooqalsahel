<x-site-layout :title="__('إضافة إعلان')">
    <div class="mx-auto max-w-[1200px] space-y-6 px-4 py-8">
        <h1 class="text-2xl font-bold">{{ __('إضافة إعلان جديد') }}</h1>
        @include('account.listings._form', [
            'action' => route('account.listings.store'),
            'listing' => null,
        ])
    </div>
</x-site-layout>