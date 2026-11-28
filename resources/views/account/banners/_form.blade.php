@php
    $banner = $banner ?? null;
    $editing = $banner !== null;
    $spec = config('souq.banner');
    $durations = $spec['durations'];

    $selected = $editing ? $banner->company_id : old('company_id', $companies->first()?->id ?? '');
    $current = $companies->firstWhere('id', (int) $selected);

    $state = [
        'companies' => $companies->map(fn ($c) => [
            'id' => $c->id, 'name' => $c->name, 'whatsapp' => $c->whatsapp,
            'website' => $c->website, 'description' => $c->description,
        ])->values(),
        'companyId' => (string) $selected,
        'mode' => old('design_mode', $banner?->design_mode ?? 'self'),
        'duration' => (string) old('duration_days', $banner?->duration_days ?? array_key_first($durations)),
        'prices' => $durations,
        'f' => [
            'name' => old('company_name', $current?->name ?? ''),
            'whatsapp' => old('company_whatsapp', $current?->whatsapp ?? auth()->user()->whatsapp ?? ''),
            'website' => old('company_website', $current?->website ?? ''),
            'description' => old('company_description', $current?->description ?? ''),
        ],
    ];

    $input = 'mt-1 block w-full rounded-[10px] border-slate-200 focus:border-teal-700 focus:ring-teal-700';
    $lbl = 'block text-sm font-semibold';
    $file = 'mt-1 block w-full text-sm file:me-3 file:rounded-lg file:border-0 file:bg-teal-50 file:px-4 file:py-2.5 file:font-semibold file:text-teal-700';
    $card = 'space-y-5 rounded-2xl border border-slate-200 bg-white p-6';
    $cur = __('ل.س');
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-6"
      x-data="{
          ...@js($state),
          pick() {
              const c = this.companies.find(c => String(c.id) === this.companyId);
              this.f = c
                  ? { name: c.name, whatsapp: c.whatsapp, website: c.website ?? '', description: c.description ?? '' }
                  : { name: '', whatsapp: '', website: '', description: '' };
          },
          get total() { return this.mode === 'self' ? Number(this.prices[this.duration] ?? 0) : 0 },
          fmt(n) { return new Intl.NumberFormat('en-US').format(n) }
      }">
    @csrf
    @if ($editing)
        @method('PUT')
        <input type="hidden" name="company_id" value="{{ $banner->company_id }}">
        <input type="hidden" name="design_mode" value="{{ $banner->design_mode }}">
    @endif

    @if ($editing)
        <div class="rounded-lg bg-amber-100 p-4 text-sm leading-6">{{ __('أي تعديل يعيد البانر إلى المراجعة ويخفيه من الصفحة الرئيسية حتى تتم الموافقة عليه من جديد.') }}</div>
    @endif

    {{-- بيانات الشركة --}}
    <section class="{{ $card }}">
        <h2 class="text-lg font-bold">{{ __('بيانات الشركة') }}</h2>

        @unless ($editing)
            <div>
                <label for="company_id" class="{{ $lbl }}">{{ __('الشركة') }}</label>
                <select id="company_id" name="company_id" x-model="companyId" @change="pick()" class="{{ $input }}">
                    <option value="">{{ __('شركة جديدة') }}</option>
                    @foreach ($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                    @endforeach
                </select>
                @error('company_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        @endunless

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="company_name" class="{{ $lbl }}">{{ __('اسم الشركة') }}</label>
                <input id="company_name" type="text" name="company_name" maxlength="100" x-model="f.name" class="{{ $input }}">
                @error('company_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="company_whatsapp" class="{{ $lbl }}">{{ __('رقم واتساب الشركة') }}</label>
                <input id="company_whatsapp" type="text" name="company_whatsapp" dir="ltr" placeholder="+9639XXXXXXXX" x-model="f.whatsapp" class="{{ $input }} text-start">
                @error('company_whatsapp')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="company_website" class="{{ $lbl }}">{{ __('موقع الشركة (اختياري)') }}</label>
            <input id="company_website" type="text" name="company_website" dir="ltr" placeholder="https://example.com" x-model="f.website" class="{{ $input }} text-start">
            @error('company_website')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="company_description" class="{{ $lbl }}">{{ __('وصف مختصر عن الشركة (اختياري)') }}</label>
            <textarea id="company_description" name="company_description" rows="3" maxlength="500" x-model="f.description" class="{{ $input }}"></textarea>
            @error('company_description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="company_logo" class="{{ $lbl }}">{{ __('شعار الشركة (اختياري)') }}</label>
            <input id="company_logo" type="file" name="company_logo" accept="image/jpeg,image/png,image/webp" class="{{ $file }}">
            @error('company_logo')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </section>

    {{-- طريقة التصميم --}}
    @unless ($editing)
        <section class="{{ $card }}">
            <h2 class="text-lg font-bold">{{ __('طريقة التصميم') }}</h2>
            <div class="grid gap-3 sm:grid-cols-2">
                <label class="flex cursor-pointer gap-3 rounded-xl border p-4" :class="mode === 'self' ? 'border-teal-700 bg-teal-50' : 'border-slate-200'">
                    <input type="radio" name="design_mode" value="self" x-model="mode" class="mt-1 text-teal-700 focus:ring-teal-700">
                    <span class="text-sm leading-6">
                        <strong>{{ __('لدي تصميم جاهز') }}</strong><br>
                        {{ __('ارفع نسختين: للديسكتوب وللموبايل') }}
                    </span>
                </label>
                <label class="flex cursor-pointer gap-3 rounded-xl border p-4" :class="mode === 'we_design' ? 'border-teal-700 bg-teal-50' : 'border-slate-200'">
                    <input type="radio" name="design_mode" value="we_design" x-model="mode" class="mt-1 text-teal-700 focus:ring-teal-700">
                    <span class="text-sm leading-6">
                        <strong>{{ __('صمّموا لي البانر') }}</strong><br>
                        {{ __('فريق التصميم لدينا يجهّزه لك') }}
                    </span>
                </label>
            </div>
            @error('design_mode')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
        </section>
    @endunless

    {{-- مسار: لدي تصميم --}}
    <div x-show="mode === 'self'" x-cloak class="space-y-6">
        <section class="{{ $card }}">
            <h2 class="text-lg font-bold">{{ __('تصميم البانر') }}</h2>

            <div>
                <label for="desktop_image" class="{{ $lbl }}">{{ __('صورة الديسكتوب') }}</label>
                <p class="text-xs text-slate-500">{{ __('المقاس المطلوب :size بكسل أو أي مقاس بنفس النسبة وبعرض لا يقل عنه. JPG أو PNG أو WebP حتى 4MB.', ['size' => $spec['desktop']['width'].'×'.$spec['desktop']['height']]) }}</p>
                @if ($editing && $banner->desktop_url)
                    <img src="{{ $banner->desktop_url }}" alt="" class="mt-2 max-h-24 rounded-lg border border-slate-200">
                @endif
                <input id="desktop_image" type="file" name="desktop_image" accept="image/jpeg,image/png,image/webp" class="{{ $file }}">
                @error('desktop_image')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="mobile_image" class="{{ $lbl }}">{{ __('صورة الموبايل') }}</label>
                <p class="text-xs text-slate-500">{{ __('المقاس المطلوب :size بكسل أو أي مقاس بنفس النسبة وبعرض لا يقل عنه. JPG أو PNG أو WebP حتى 4MB.', ['size' => $spec['mobile']['width'].'×'.$spec['mobile']['height']]) }}</p>
                @if ($editing && $banner->mobile_url)
                    <img src="{{ $banner->mobile_url }}" alt="" class="mt-2 max-h-24 rounded-lg border border-slate-200">
                @endif
                <input id="mobile_image" type="file" name="mobile_image" accept="image/jpeg,image/png,image/webp" class="{{ $file }}">
                @error('mobile_image')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </section>

        <section class="{{ $card }}">
            <h2 class="text-lg font-bold">{{ __('المدة والدفع') }}</h2>

            <div>
                <label for="duration_days" class="{{ $lbl }}">{{ __('مدة الإعلان') }}</label>
                <select id="duration_days" name="duration_days" x-model="duration" class="{{ $input }}">
                    @foreach ($durations as $days => $price)
                        <option value="{{ $days }}">{{ $days }} {{ __('يوم') }} — {{ number_format($price) }} {{ $cur }}</option>
                    @endforeach
                </select>
                @error('duration_days')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-between border-t border-slate-200 pt-4 text-base font-bold">
                <span>{{ __('الإجمالي المطلوب') }}</span>
                <span class="text-teal-700" x-text="fmt(total) + ' {{ $cur }}'"></span>
            </div>

            <div class="space-y-1 rounded-xl bg-teal-50 p-4 text-sm leading-6">
                <p class="font-semibold">{{ __('طريقة الدفع (شام كاش)') }}</p>
                <p>{{ __('حوّل المبلغ الإجمالي إلى الرقم التالي ثم ارفع صورة إشعار التحويل:') }}</p>
                <p dir="ltr" class="text-center text-lg font-bold tracking-wide">{{ config('souq.shamcash_number') }}</p>
            </div>

            <div>
                <label for="payment_receipt" class="{{ $lbl }}">{{ $editing ? __('إشعار دفع جديد (اختياري عند التعديل)') : __('إشعار الدفع') }}</label>
                <input id="payment_receipt" type="file" name="payment_receipt" accept="image/jpeg,image/png,image/webp" class="{{ $file }}">
                @error('payment_receipt')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </section>
    </div>

    {{-- مسار: صمّموا لي --}}
    <div x-show="mode === 'we_design'" x-cloak>
        <section class="{{ $card }}">
            <h2 class="text-lg font-bold">{{ __('وصف ما تريده في البانر') }}</h2>
            <p class="text-sm leading-6 text-slate-600">{{ __('اكتب النص المطلوب على البانر والألوان المفضلة وأي تفاصيل أخرى. سيتواصل معك فريق التصميم عبر واتساب الشركة للاتفاق على التفاصيل.') }}</p>
            <div>
                <textarea name="brief" rows="6" maxlength="2000" class="{{ $input }}">{{ old('brief', $banner?->brief) }}</textarea>
                @error('brief')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="rounded-lg bg-amber-100 p-4 text-sm leading-6">{{ __('لا حاجة للدفع الآن: سعر التصميم والنشر يُتفق عليه مباشرة مع الفريق عبر واتساب.') }}</div>
        </section>
    </div>

    {{-- أمور مشتركة --}}
    <section class="{{ $card }}">
        <div>
            <label for="link_url" class="{{ $lbl }}">{{ __('رابط عند النقر على البانر (اختياري)') }}</label>
            <p class="text-xs text-slate-500">{{ __('إن تُرك فارغاً سيفتح البانر واتساب الشركة.') }}</p>
            <input id="link_url" type="text" name="link_url" dir="ltr" placeholder="https://example.com"
                   value="{{ old('link_url', $banner?->link_url) }}" class="{{ $input }} text-start">
            @error('link_url')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        @unless ($editing)
            <div>
                <label class="flex items-start gap-2 text-sm leading-6">
                    <input type="checkbox" name="terms" value="1" @checked(old('terms'))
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
            <span x-show="mode === 'self'">{{ $editing ? __('حفظ وإرسال للمراجعة') : __('إرسال البانر للمراجعة') }}</span>
            <span x-show="mode === 'we_design'" x-cloak>{{ $editing ? __('حفظ التعديلات') : __('إرسال طلب التصميم') }}</span>
        </button>
        <a href="{{ route('account.banners.index') }}" class="block text-center text-sm font-semibold text-slate-500 hover:text-slate-900">{{ __('إلغاء') }}</a>
    </section>
</form>