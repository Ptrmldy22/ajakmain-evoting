<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    public const TYPE_BALLOT_PACKAGE = 'ballot_package';
    public const TYPE_MERCH_PRODUCT = 'merch_product';

    protected $fillable = [
        'event_id',
        'name',
        'type',
        'description',
        'price',
        'ballot_yield',
        'image_url',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'ballot_yield' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeBallotPackages(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_BALLOT_PACKAGE);
    }

    public function scopeMerchProducts(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_MERCH_PRODUCT);
    }
}

