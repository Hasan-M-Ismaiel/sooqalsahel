<form method="GET" action="{{ route('listings.index') }}"
      class="mx-auto flex w-full max-w-[1000px] flex-col gap-2.5 rounded-2xl bg-white p-3 text-slate-900 shadow-sm md:flex-row">
    <input type="text" name="q" value="{{ request('q') }}"
           placeholder="{{ __('ابحث باسم الإعلان... مثال: شقة، سيارة، آيفون') }}"
           class="h-[52px] flex-1 rounded-[10px] border border-slate-200 px-4 text-[15px] placeholder:text-slate-400 focus:border-teal-700 focus:ring-teal-700">

    <select name="region" class="h-[52px] rounded-[10px] border border-slate-200 text-[15px] focus:border-teal-700 focus:ring-teal-700 md:w-48">
        <option value="">{{ __('كل المناطق') }}</option>
        @foreach ($regions as $region)
            <option value="{{ $region->slug }}" @selected(request('region') === $region->slug)>{{ $region->name }}</option>
        @endforeach
    </select>

    <select name="category" class="h-[52px] rounded-[10px] border border-slate-200 text-[15px] focus:border-teal-700 focus:ring-teal-700 md:w-48">
        <option value="">{{ __('كل التصنيفات') }}</option>
        @foreach ($categories as $category)
            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
        @endforeach
    </select>

    <button type="submit" class="h-[52px] rounded-lg bg-teal-700 px-8 text-base font-semibold text-white hover:bg-teal-800">{{ __('بحث') }}</button>
</form>