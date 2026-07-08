<?php

namespace App\Models;

use Database\Factories\StockFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stock extends Model
{
    /** @use HasFactory<StockFactory> */
    use HasFactory;

    protected $fillable = ['location_id', 'product_id', 'quantity'];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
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

    /**
     * Admins see every location's stock. Operators see all locations too
     * (read-only outside their own shop) — visibility scoping here is
     * intentionally the same for both roles; mutation is what's restricted,
     * enforced separately by StockPolicy.
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $query;
    }
}
