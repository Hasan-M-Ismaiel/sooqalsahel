<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Listing extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    // user_id و status و rejection_reason و published_at ما بتتعبى من الفورم
    protected $fillable = [
        'category_id',
        'region_id',
        'title',
        'description',
        'price',
        'is_featured',
        'payment_receipt',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
            'sold_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class)->orderBy('sort_order');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    protected static function booted(): void
    {
        // أي حذف (من الموقع أو من اللوحة) بينظّف الصور والإشعار من القرص
        static::deleting(function (Listing $listing) {
            foreach ($listing->images as $image) {
                Storage::disk('public')->delete($image->path);
            }
            if ($listing->payment_receipt) {
                Storage::delete($listing->payment_receipt);
            }
        });
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->images->first()?->url;
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->whereNull('sold_at');
    }

    public function getClosedLabelAttribute(): string
    {
        return $this->closedText('badge');
    }

    public function getCloseActionLabelAttribute(): string
    {
        return $this->closedText('action');
    }

    private function closedText(string $key): string
    {
        $map = config('souq.closed');
        $entry = $map[$this->category?->slug ?? 'default'] ?? $map['default'];

        return __($entry[$key]);
    }
}
