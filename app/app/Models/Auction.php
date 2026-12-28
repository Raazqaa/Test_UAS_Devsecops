<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'seller_id',
    'title',
    'description',
    'category',
    'quantity',
    'starting_price',
    'current_price',
    'min_increment',
    'expires_at',
    'ends_at',
    'status',
    'winner_id',
    'closed_at',
])]
class Auction extends Model
{
    use HasFactory;

    public const STATUS_OPEN = 'open';

    public const STATUS_CLOSED = 'closed';

    public const STATUS_SOLD = 'sold';

    public const CATEGORIES = [
        'Bakery & Roti',
        'Makanan Siap Saji',
        'Bahan Segar',
        'Minuman',
        'Snack & Kue',
    ];

    protected function casts(): array
    {
        return [
            'starting_price' => 'integer',
            'current_price' => 'integer',
            'min_increment' => 'integer',
            'expires_at' => 'datetime',
            'ends_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'winner_id');
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class)->orderByDesc('amount')->orderBy('created_at');
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_OPEN);
    }

    public function isOpen(): bool
    {
        return $this->status === self::STATUS_OPEN && $this->ends_at->isFuture();
    }

    public function minimumNextBid(): int
    {
        $hasBids = $this->relationLoaded('bids')
            ? $this->bids->isNotEmpty()
            : $this->bids()->exists();

        if (! $hasBids) {
            return $this->starting_price;
        }

        return $this->current_price + $this->min_increment;
    }
}
