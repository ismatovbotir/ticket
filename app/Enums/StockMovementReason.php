<?php

namespace App\Enums;

enum StockMovementReason: string
{
    case ReceiptSale = 'receipt_sale';
    case OrderFulfillmentIn = 'order_fulfillment_in';
    case OrderFulfillmentOut = 'order_fulfillment_out';
    case Adjustment = 'adjustment';
}
