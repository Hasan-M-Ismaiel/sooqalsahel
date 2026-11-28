@php
    $editing = isset($listing);
    $cur = __('ل.س');
    $input = 'mt-1 block w-full rounded-[10px] border-slate-200 focus:border-teal-700 focus:ring-teal-700';
    $lbl = 'block text-sm font-semibold';
    $file = 'mt-1 block w-full text-sm file:me-3 file:rounded-lg file:border-0 file:bg-teal-50 file:px-4 file:py-2.5 file:font-semibold file:text-teal-700';
    $alpine = [
        'featured' => (bool) old('is_featured', false),
        'base' => $editing ? 0 : config('souq.listing_fee'),
        'featuredFee' => config('souq.featured_fee'),
        'imgCount' => 0,
    ];
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data"
      x-data="{ ...@js($alpine), get total() { return this.base + (this.featured ? this.featuredFee : 0) }, fmt(n) { return new Intl.NumberFormat('en-US').format(n) } }"
      class="flex flex-col gap-6 lg:flex-row">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    {{-- بيانات الإعلان --}}
    <div class="min-w-0 flex-1 space-y-5 rounded-2xl border border-slate-200 bg-white p-6">
        @if ($editing)
            <div class="rounded-lg bg-amber-100 p-4 text-sm leading-6">{{ __('أي تعديل يعيد الإعلان إلى حالة "قيد المراجعة" ويختفي من الموقع حتى تتم الموافقة عليه من جديد.') }}</div>
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="category_id" class="{{ $lbl }}">{{ __('التصنيف') }}</label>
                <select id="category_id" name="category_id" required class="{{ $input }}">
                    <option value="">{{ __('اختر التصنيف') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $listing?->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="region_id" class="{{ $lbl }}">{{ __('المنطقة') }}</label>
                <select id="region_id" name="region_id" required class="{{ $input }}">
                    <option value="">{{ __('اختر المنطقة') }}</option>
                    @foreach ($regions as $region)
                        <option value="{{ $region->id }}" @selected(old('region_id', $listing?->region_id) == $region->id)>{{ $region->name }}</option>
                    @endforeach
                </select>
                @error('region_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="title" class="{{ $lbl }}">{{ __('عنوان الإعلان') }}</label>
            <input id="title" type="text" name="title" maxlength="150" required
                   value="{{ old('title', $listing?->title) }}" class="{{ $input }}">
            @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="price" class="{{ $lbl }}">{{ __('السعر بالليرة السورية') }}</label>
            <div class="relative">
                <input id="price" type="number" name="price" min="1" step="1" required dir="ltr"
                       value="{{ old('price', $listing?->price) }}" class="{{ $input }} text-start pe-14">
                <span class="pointer-events-none absolute inset-y-0 end-4 flex items-center text-sm text-slate-500">{{ $cur }}</span>
            </div>
            @error('price')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="description" class="{{ $lbl }}">{{ __('وصف الإعلان') }}</label>
            <textarea id="description" name="description" rows="6" required class="{{ $input }}">{{ old('description', $listing?->description) }}</textarea>
            @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-3">
            <label class="{{ $lbl }}">{{ __('صور الإعلان') }}</label>
            <p class="text-xs text-slate-500">{{ __('من 1 إلى 5 صور (JPG أو PNG أو WebP، حتى 3MB للصورة).') }}</p>

            @if ($editing && $listing->images->isNotEmpty())
                <div class="grid grid-cols-3 gap-3 sm:grid-cols-5">
                    @foreach ($listing->images as $img)
                        <label class="block cursor-pointer overflow-hidden rounded-lg border border-slate-200">
                            <img src="{{ $img->url }}" alt="" class="h-24 w-full object-cover">
                            <span class="flex items-center gap-2 bg-white px-2 py-1.5 text-xs">
                                <input type="checkbox" name="remove_images[]" value="{{ $img->id }}"
                                       class="rounded border-slate-300 text-red-600 focus:ring-red-600"
                                       @checked(in_array($img->id, old('remove_images', [])))>
                                {{ __('حذف') }}
                            </span>
                        </label>
                    @endforeach
                </div>
            @endif

            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp"
                   @change="imgCount = $event.target.files.length" class="{{ $file }}">
            <p x-show="imgCount" class="text-xs text-slate-500"><span x-text="imgCount"></span> {{ __('صورة مختارة') }}</p>

            @error('images')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            @foreach ($errors->get('images.*') as $messages)
                @foreach ($messages as $msg)
                    <p class="text-sm text-red-600">{{ $msg }}</p>
                @endforeach
            @endforeach
        </div>
    </div>

    {{-- الدفع والتمييز --}}
    <aside class="w-full shrink-0 lg:w-[340px]">
        <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 lg:sticky lg:top-6">
            <h2 class="text-lg font-bold">{{ __('ملخص الدفع') }}</h2>

            @if (! $editing || ! $listing->is_featured)
                <label class="flex cursor-pointer gap-3 rounded-xl border border-amber-300 bg-amber-50 p-4">
                    <input type="checkbox" name="is_featured" value="1" x-model="featured"
                           class="mt-1 rounded border-slate-300 text-teal-700 focus:ring-teal-700">
                    <span class="text-sm leading-6">
                        <strong>{{ __('اجعل إعلانك مميزاً') }}</strong><br>
                        {{ __('يظهر بأعلى الصفحة الرئيسية ضمن الإعلانات المميزة مقابل') }}
                        <span x-text="fmt(featuredFee)"></span> {{ $cur }} {{ __('إضافية.') }}
                    </span>
                </label>
            @else
                <p class="rounded-lg bg-amber-100 p-3 text-sm font-semibold">{{ __('هذا الإعلان مميز') }}</p>
            @endif

            <dl class="space-y-2 text-sm">
                @unless ($editing)
                    <div class="flex justify-between"><dt class="text-slate-500">{{ __('رسوم نشر الإعلان') }}</dt><dd class="font-semibold" x-text="fmt(base) + ' {{ $cur }}'"></dd></div>
                @endunless
                <div class="flex justify-between" x-show="featured"><dt class="text-slate-500">{{ __('رسوم التمييز') }}</dt><dd class="font-semibold" x-text="fmt(featuredFee) + ' {{ $cur }}'"></dd></div>
                <div class="flex justify-between border-t border-slate-200 pt-3 text-base font-bold"><dt>{{ __('الإجمالي المطلوب') }}</dt><dd class="text-teal-700" x-text="fmt(total) + ' {{ $cur }}'"></dd></div>
            </dl>

            <div class="space-y-1 rounded-xl bg-teal-50 p-4 text-sm leading-6">
                <p class="font-semibold">{{ __('طريقة الدفع (شام كاش)') }}</p>
                <p>{{ __('حوّل المبلغ الإجمالي إلى الرقم التالي ثم ارفع صورة إشعار التحويل:') }}</p>
                <p dir="ltr" class="text-center text-lg font-bold tracking-wide">{{ config('souq.shamcash_number') }}</p>
            </div>

            <div>
                <label for="payment_receipt" class="{{ $lbl }}">
                    {{ $editing ? __('إشعار دفع جديد (فقط إذا طُلب منك أو عند طلب التمييز)') : __('إشعار الدفع') }}
                </label>
                <input id="payment_receipt" type="file" name="payment_receipt" accept="image/jpeg,image/png,image/webp"
                       @unless ($editing) required @endunless class="{{ $file }}">
                @error('payment_receipt')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            @unless ($editing)
                <div>
                    <label class="flex items-start gap-2 text-sm leading-6">
                        <input type="checkbox" name="terms" value="1" required @checked(old('terms'))
                               class="mt-1.5 rounded border-slate-300 text-teal-700 focus:ring-teal-700">
                        <span>
                            {{ __('قرأت وأوافق على') }}
                            <a href="{{ route('terms') }}" target="_blank" class="font-semibold text-teal-700 underline">{{ __('الشروط والأحكام') }}</a>
                            {{ __('وأقرّ بأن المعلومات والصور المرفقة صحيحة.') }}
                        </span>
                    </label>
                    @error('terms')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            @endunless

            <button type="submit" class="h-[52px] w-full rounded-lg bg-teal-700 text-base font-semibold text-white hover:bg-teal-800">
                {{ $editing ? __('حفظ وإرسال للمراجعة') : __('إرسال الإعلان للمراجعة') }}
            </button>
            <a href="{{ route('account.listings.index') }}" class="block text-center text-sm font-semibold text-slate-500 hover:text-slate-900">{{ __('إلغاء') }}</a>
        </div>
    </aside>
</form>