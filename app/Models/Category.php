<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name_ar', 'name_en', 'slug', 'sort_order'];

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    // $category->name يرجّع الاسم حسب لغة الموقع الحالية
    public function getNameAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->name_ar : $this->name_en;
    }
}