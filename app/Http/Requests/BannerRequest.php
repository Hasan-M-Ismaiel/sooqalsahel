<?php

namespace App\Http\Requests;

use App\Models\Banner;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // الملكية بتنفحص بالـ Policy داخل المتحكم
    }

    public function rules(): array
    {
        $banner = $this->route('banner'); // null عند الإنشاء
        $creating = $banner === null;
        $mode = $creating ? $this->input('design_mode') : $banner->design_mode;
        $spec = config('souq.banner');
        $image = ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];

        $rules = [
            'company_id' => $creating
                ? ['nullable', Rule::exists('companies', 'id')->where('user_id', $this->user()->id)]
                : ['nullable'],
            'company_name' => ['required', 'string', 'max:100'],
            'company_whatsapp' => ['required', 'string', 'regex:/^\+?[0-9]{8,15}$/'],
            'company_website' => ['nullable', 'url:http,https', 'max:255'],
            'company_description' => ['nullable', 'string', 'max:500'],
            'company_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'design_mode' => $creating
                ? ['required', Rule::in([Banner::MODE_SELF, Banner::MODE_WE_DESIGN])]
                : ['nullable'],
            'link_url' => ['nullable', 'url:http,https', 'max:255'],
            'terms' => $creating ? ['accepted'] : ['nullable'],
        ];

        if ($mode === Banner::MODE_SELF) {
            $rules += [
                'duration_days' => ['required', Rule::in(array_keys($spec['durations']))],
                'desktop_image' => [$creating ? 'required' : 'nullable', ...$image, $this->dimensions($spec['desktop'])],
                'mobile_image' => [$creating ? 'required' : 'nullable', ...$image, $this->dimensions($spec['mobile'])],
                'payment_receipt' => [$creating ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            ];
        } elseif ($mode === Banner::MODE_WE_DESIGN) {
            $rules['brief'] = ['required', 'string', 'min:20', 'max:2000'];
        }

        return $rules;
    }

    public function messages(): array
    {
        $d = config('souq.banner.desktop');
        $m = config('souq.banner.mobile');

        return [
            'desktop_image.dimensions' => __('صورة الديسكتوب يجب أن تكون بنسبة :ratio وبعرض لا يقل عن :w بكسل (مثلاً :size).', [
                'ratio' => $this->ratio($d), 'w' => $d['width'], 'size' => $d['width'].'×'.$d['height'],
            ]),
            'mobile_image.dimensions' => __('صورة الموبايل يجب أن تكون بنسبة :ratio وبعرض لا يقل عن :w بكسل (مثلاً :size).', [
                'ratio' => $this->ratio($m), 'w' => $m['width'], 'size' => $m['width'].'×'.$m['height'],
            ]),
        ];
    }

    public function attributes(): array
    {
        return [
            'company_id' => __('الشركة'),
            'company_name' => __('اسم الشركة'),
            'company_whatsapp' => __('رقم واتساب الشركة'),
            'company_website' => __('موقع الشركة'),
            'company_description' => __('وصف الشركة'),
            'company_logo' => __('شعار الشركة'),
            'design_mode' => __('طريقة التصميم'),
            'duration_days' => __('مدة الإعلان'),
            'desktop_image' => __('صورة الديسكتوب'),
            'mobile_image' => __('صورة الموبايل'),
            'link_url' => __('رابط البانر'),
            'brief' => __('وصف التصميم المطلوب'),
            'payment_receipt' => __('إشعار الدفع'),
            'terms' => __('الشروط والأحكام'),
        ];
    }

    private function dimensions(array $d): string
    {
        return "dimensions:min_width={$d['width']},min_height={$d['height']},ratio={$d['width']}/{$d['height']}";
    }

    private function ratio(array $d): string
    {
        $g = $this->gcd($d['width'], $d['height']);

        return ($d['width'] / $g).':'.($d['height'] / $g);
    }

    private function gcd(int $a, int $b): int
    {
        return $b === 0 ? $a : $this->gcd($b, $a % $b);
    }
}