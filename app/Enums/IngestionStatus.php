<?php

namespace App\Enums;

enum IngestionStatus: string
{
    case Received = 'received';
    case Processed = 'processed';
    case Failed = 'failed';
}
