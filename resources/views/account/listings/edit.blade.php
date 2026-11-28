<x-site-layout :title="__('تعديل الإعلان')">
    <div class="mx-auto max-w-[1200px] space-y-6 px-4 py-8">
        <h1 class="text-2xl font-bold">{{ __('تعديل الإعلان') }}</h1>
        @include('account.listings._form', [
            'action' => route('account.listings.update', $listing),
        ])
    </div>
</x-site-layout>