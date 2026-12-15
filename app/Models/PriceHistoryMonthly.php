<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PriceHistoryMonthly extends Model
{
    protected $table = 'price_history_monthly';
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'store_id',
        'year',
        'month',
        'avg_price',
        'min_price',
        'max_price',
        'sample_count',
    ];

    protected function casts(): array
    {
        return [
            'year'         => 'integer',
            'month'        => 'integer',
            'avg_price'    => 'decimal:4',
            'min_price'    => 'decimal:4',
            'max_price'    => 'decimal:4',
            'sample_count' => 'integer',
            'created_at'   => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }
}
