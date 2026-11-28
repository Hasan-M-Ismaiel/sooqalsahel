<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Company extends Model
{
    // user_id و logo_path ما بيتعبّوا من الفورم مباشرة
    protected $fillable = ['name', 'whatsapp', 'website', 'description'];

    protected static function booted(): void
    {
        static::deleting(function (Company $company) {
            $company->banners->each->delete(); // لتنظيف صور البانرات من القرص
            if ($company->logo_path) {
                Storage::disk('public')->delete($company->logo_path);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function banners(): HasMany
    {
        return $this->hasMany(Banner::class);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo_path ? asset('storage/'.$this->logo_path) : null;
    }
}