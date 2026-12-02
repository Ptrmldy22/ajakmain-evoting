<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaction extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';

    protected $fillable = [
        'user_id',
        'invoice_code',
        'buyer_name',
        'buyer_email',
        'product_id',
        'target_candidate_id',
        'quantity',
        'total_amount',
        'payment_status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'total_amount' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function targetCandidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class, 'target_candidate_id');
    }

    public function ballotToken(): HasOne
    {
        return $this->hasOne(BallotToken::class);
    }

    public function maskedBuyerName(): string
    {
        $parts = preg_split('/\s+/', trim($this->buyer_name)) ?: [];

        $masked = array_map(function (string $part): string {
            $length = mb_strlen($part);
            if ($length <= 2) {
                return mb_substr($part, 0, 1) . '*';
            }

            return mb_substr($part, 0, 2) . str_repeat('*', min($length - 2, 4));
        }, $parts);

        return implode(' ', $masked);
    }
}

