<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Banner extends Model
{
    public const MODE_SELF = 'self';
    public const MODE_WE_DESIGN = 'we_design';

    public const STATUS_AWAITING_DESIGN = 'awaiting_design';
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = ['design_mode', 'brief', 'duration_days', 'link_url'];

    protected function casts(): array
    {
        return [
            'duration_days' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (Banner $banner) {
            foreach (['desktop_image', 'mobile_image'] as $field) {
                if ($banner->{$field}) {
                    Storage::disk('public')->delete($banner->{$field});
                }
            }
            if ($banner->payment_receipt) {
                Storage::delete($banner->payment_receipt);
            }
        });
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    // الفعّال = منشور وضمن فترة العرض
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now());
    }

    public function getDesktopUrlAttribute(): ?string
    {
        return $this->desktop_image ? asset('storage/'.$this->desktop_image) : null;
    }

    public function getMobileUrlAttribute(): ?string
    {
        return $this->mobile_image ? asset('storage/'.$this->mobile_image) : null;
    }

    // النقر على البانر: موقع الشركة إن وُجد، وإلا واتساب الشركة
    public function getTargetUrlAttribute(): string
    {
        return $this->link_url ?: 'https://wa.me/'.ltrim($this->company->whatsapp, '+');
    }
}