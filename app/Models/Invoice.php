<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasUuids, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'store_id',
        'nfe_key',
        'nfe_url',
        'purchase_date',
        'total_value',
        'items_total',
        'items_imported',
        'items_ignored',
        'status',
        'error_message',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date'  => 'date',
            'total_value'    => 'decimal:2',
            'items_total'    => 'integer',
            'items_imported' => 'integer',
            'items_ignored'  => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(Price::class);
    }
}
