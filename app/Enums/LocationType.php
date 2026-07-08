<?php

namespace App\Enums;

enum LocationType: string
{
    case Shop = 'shop';
    case Warehouse = 'warehouse';

    public function label(): string
    {
        return match ($this) {
            self::Shop => __('Shop'),
            self::Warehouse => __('Warehouse'),
        };
    }
}
