<?php

namespace App\Models;

use App\Enums\IngestionSource;
use App\Enums\IngestionStatus;
use Database\Factories\ApiIngestionLogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiIngestionLog extends Model
{
    /** @use HasFactory<ApiIngestionLogFactory> */
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = ['source', 'location_id', 'payload', 'status', 'error_message'];

    protected function casts(): array
    {
        return [
            'source' => IngestionSource::class,
            'payload' => 'array',
            'status' => IngestionStatus::class,
        ];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }
}
