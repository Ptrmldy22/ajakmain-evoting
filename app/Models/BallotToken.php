<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BallotToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'event_id',
        'token_code',
        'vote_value',
        'is_redeemed',
        'redeemed_candidate_id',
        'redeemed_at',
    ];

    protected function casts(): array
    {
        return [
            'vote_value' => 'integer',
            'is_redeemed' => 'boolean',
            'redeemed_at' => 'datetime',
        ];
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function redeemedCandidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class, 'redeemed_candidate_id');
    }
}

