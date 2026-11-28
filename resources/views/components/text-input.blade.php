@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block h-12 w-full rounded-[10px] border-slate-200 text-[15px] placeholder:text-slate-400 focus:border-teal-700 focus:ring-teal-700 disabled:bg-slate-100']) }}>