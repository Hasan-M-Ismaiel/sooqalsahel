@props(['title'])

<x-site-layout :title="$title">
    <div class="mx-auto max-w-[800px] space-y-5 px-4 py-10">
        <h1 class="text-3xl font-bold">{{ $title }}</h1>
        <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 text-[15px] leading-7">
            {{ $slot }}
        </div>
    </div>
</x-site-layout>