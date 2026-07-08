<?php

namespace App\Services;

use App\Enums\SuggestionBasis;

final class OrderSuggestionResult
{
    public function __construct(
        public readonly float $suggestedQuantity,
        public readonly SuggestionBasis $basis,
        public readonly float $currentStock,
        public readonly ?float $avgDailySales,
    ) {}
}
