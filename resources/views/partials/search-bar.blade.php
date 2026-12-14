<form method="GET" action="{{ route('listings.index') }}"
      class="mx-auto flex w-full max-w-[1000px] flex-col gap-3 rounded-2xl bg-white p-4 text-start text-slate-900 shadow-xl shadow-teal-900/20 md:flex-row md:items-center md:p-3">

    <div class="relative flex-1">
        <input type="text" name="q" value="{{ request('q') }}"
               placeholder="{{ __('ابحث باسم الإعلان... مثال: شقة، سيارة، آيفون') }}"
               class="h-12 w-full rounded-xl border border-slate-200 ps-4 pe-12 text-[15px] placeholder:text-slate-400 focus:border-teal-700 focus:ring-teal-700 md:h-[52px]">
        <x-phosphor-magnifying-glass-bold aria-hidden="true" class="pointer-events-none absolute end-4 top-1/2 h-5 w-5 -translate-y-1/2 text-teal-700" />
    </div>

    <div class="relative md:w-52">
        <select name="region"
                class="h-12 w-full appearance-none rounded-xl border border-slate-200 bg-white ps-10 pe-12 text-[15px] font-semibold focus:border-teal-700 focus:ring-teal-700 md:h-[52px]">
            <option value="">{{ __('كل المناطق') }}</option>
            @foreach ($regions as $region)
                <option value="{{ $region->slug }}" @selected(request('region') === $region->slug)>{{ $region->name }}</option>
            @endforeach
        </select>
        <x-phosphor-map-pin-fill aria-hidden="true" class="pointer-events-none absolute end-4 top-1/2 h-5 w-5 -translate-y-1/2 text-teal-700" />
        <x-phosphor-caret-down-bold aria-hidden="true" class="pointer-events-none absolute start-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" />
    </div>

    <div class="relative md:w-52">
        <select name="category"
                class="h-12 w-full appearance-none rounded-xl border border-slate-200 bg-white ps-10 pe-12 text-[15px] font-semibold focus:border-teal-700 focus:ring-teal-700 md:h-[52px]">
            <option value="">{{ __('كل التصنيفات') }}</option>
            @foreach ($categories as $category)
                <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
            @endforeach
        </select>
        <x-phosphor-squares-four-fill aria-hidden="true" class="pointer-events-none absolute end-4 top-1/2 h-5 w-5 -translate-y-1/2 text-teal-700" />
        <x-phosphor-caret-down-bold aria-hidden="true" class="pointer-events-none absolute start-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" />
    </div>

    <button type="submit"
            class="flex h-12 items-center justify-center gap-2 rounded-xl bg-teal-700 px-8 text-base font-semibold text-white hover:bg-teal-800 md:h-[52px]">
        <x-phosphor-magnifying-glass-bold aria-hidden="true" class="h-5 w-5" />
        {{ __('بحث') }}
    </button>
</form>