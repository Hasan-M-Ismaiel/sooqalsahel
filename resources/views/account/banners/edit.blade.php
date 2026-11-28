<x-site-layout :title="__('تعديل بانر الشركة')">
    <div class="mx-auto max-w-[800px] space-y-6 px-4 py-8">
        <h1 class="text-2xl font-bold">{{ __('تعديل بانر الشركة') }}</h1>
        @include('account.banners._form', [
            'action' => route('account.banners.update', $banner),
        ])
    </div>
</x-site-layout>