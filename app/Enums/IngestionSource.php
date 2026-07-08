<?php

namespace App\Enums;

enum IngestionSource: string
{
    case ShopReceipt = 'shop_receipt';
    case LocalItems = 'local_items';
}
