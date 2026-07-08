<?php

namespace App\Models;

use App\Enums\SuggestionBasis;
use Database\Factories\OrderSuggestionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderSuggestion extends Model
{
    /** @use HasFactory<OrderSuggestionFactory> */
    use HasFactory;

    const UPDATED_AT = null;

    const CREATED_AT = null;

    protected $fillable = ['location_id', 'product_id', 'suggested_quantity', 'basis', 'current_stock_snapshot', 'avg_daily_sales', 'computed_at'];

    protected function casts(): array
    {
        return [
            'suggested_quantity' => 'decimal:3',
            'basis' => SuggestionBasis::class,
            'current_stock_snapshot' => 'decimal:3',
            'avg_daily_sales' => 'decimal:3',
            'computed_at' => 'datetime',
        ];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
