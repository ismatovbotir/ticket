<?php

namespace App\Models;

use Database\Factories\PosFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Pos extends Model
{
    /** @use HasFactory<PosFactory> */
    use HasFactory;

    protected $table = 'pos';

    protected $fillable = ['location_id', 'name', 'code', 'is_active'];

    protected $hidden = ['api_token_hash'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(Receipt::class);
    }

    /**
     * Generate a new plaintext API token for this POS, store its hash, and
     * return the plaintext once — it cannot be recovered after this call.
     */
    public function issueApiToken(): string
    {
        $token = Str::random(40);

        $this->forceFill(['api_token_hash' => hash('sha256', $token)])->save();

        return $token;
    }
}
