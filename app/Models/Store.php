<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Store extends Model
{
    use HasUuids, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'cnpj',
        'name',
        'address',
        'city',
        'state',
        'lat',
        'lng',
        'geocoded',
        'zip_code',
        'cnae',
        'logo_url',
    ];

    protected function casts(): array
    {
        return [
            'lat'       => 'decimal:8',
            'lng'       => 'decimal:8',
            'geocoded'  => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Normaliza logo_url para sempre retornar uma URL completa.
     * - Se for uma URL externa (http/https): retorna como está
     * - Se for um caminho relativo (upload via admin): gera URL do storage
     */
    protected function logoUrl(): Attribute
    {
        return Attribute::make(
            get: function (?string $value): ?string {
                if (empty($value)) return null;
                if (str_starts_with($value, 'http')) return $value;
                return Storage::disk('public')->url($value);
            },
        );
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(Price::class);
    }
}
