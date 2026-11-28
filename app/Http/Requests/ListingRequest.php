<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // الملكية بتنفحص بالـ Policy داخل المتحكم
    }

    public function rules(): array
    {
        $listing = $this->route('listing'); // null عند الإنشاء
        $creating = $listing === null;
        $needsReceipt = $creating || ($this->boolean('is_featured') && ! $listing->is_featured);

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'region_id' => ['required', 'exists:regions,id'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'price' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'images' => [$creating ? 'required' : 'nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
            'is_featured' => ['nullable', 'boolean'],
            'payment_receipt' => [$needsReceipt ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'terms' => $creating ? ['accepted'] : ['nullable'],
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => __('التصنيف'),
            'region_id' => __('المنطقة'),
            'title' => __('عنوان الإعلان'),
            'description' => __('وصف الإعلان'),
            'price' => __('السعر'),
            'images' => __('الصور'),
            'images.*' => __('الصورة'),
            'payment_receipt' => __('إشعار الدفع'),
            'terms' => __('الشروط والأحكام'),
        ];
    }
}
