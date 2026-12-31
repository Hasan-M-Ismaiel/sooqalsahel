<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Services\EmailOtpService;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'whatsapp',
        'phone',
        'password',
    ];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'phone_verified_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAdmin();
    }

    protected static function booted(): void
    {
        // حذف الحساب بينظّف صور الإعلانات والبانرات من القرص
        static::deleting(function (User $user) {
            $user->listings->each->delete();
            $user->companies->each->delete();
        });
    }

    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }

    public function banners(): HasManyThrough
    {
        return $this->hasManyThrough(Banner::class, Company::class);
    }

    public function getPhoneDialAttribute(): ?string
    {
        if (! $this->phone) {
            return null;
        }

        return str_starts_with($this->phone, '+') || str_starts_with($this->phone, '0')
            ? $this->phone
            : '+' . $this->phone;
    }

    public function sendEmailVerificationNotification(): void
    {
        app(EmailOtpService::class)->send($this);
    }

    public function hasVerifiedEmail(): bool
    {
        // الحساب موثّق إذا تأكد البريد أو رقم الهاتف (SMS)
        return $this->email_verified_at !== null || $this->phone_verified_at !== null;
    }

    public function sendPasswordResetNotification($token): void
    {
        // لا نرسل رابط إعادة التعيين إلا لبريد موثّق
        if ($this->email_verified_at === null) {
            return;
        }

        parent::sendPasswordResetNotification($token);
    }
}
