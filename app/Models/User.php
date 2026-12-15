<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, HasUuids, Notifiable, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name',
        'email',
        'password',
        'password_hash',
        'google_id',
        'avatar_url',
        'lat',
        'lng',
        'xp',
        'level',
        'is_admin',
    ];

    protected $hidden = [
        'password_hash',
    ];

    // Mapeia o campo de senha do Laravel para password_hash
    public function getAuthPassword(): string
    {
        return $this->password_hash ?? '';
    }

    public function setPasswordAttribute(string $value): void
    {
        $this->attributes['password_hash'] = $value;
    }

    public function getPasswordAttribute(): ?string
    {
        return $this->attributes['password_hash'] ?? null;
    }

    protected function casts(): array
    {
        return [
            'lat'        => 'decimal:8',
            'lng'        => 'decimal:8',
            'xp'         => 'integer',
            'level'      => 'integer',
            'is_admin'   => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return (bool) $this->is_admin;
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function priceAlerts(): HasMany
    {
        return $this->hasMany(PriceAlert::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function xpHistory(): HasMany
    {
        return $this->hasMany(XpHistory::class);
    }

    public function userAchievements(): HasMany
    {
        return $this->hasMany(UserAchievement::class);
    }
}
