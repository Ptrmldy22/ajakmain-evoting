<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'candidate_number',
        'name',
        'tagline',
        'bio',
        'photo_url',
        'total_votes',
    ];

    protected function casts(): array
    {
        return [
            'total_votes' => 'integer',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'target_candidate_id');
    }

    public function redeemedTokens(): HasMany
    {
        return $this->hasMany(BallotToken::class, 'redeemed_candidate_id');
    }

    public function voteLogs(): HasMany
    {
        return $this->hasMany(VoteLog::class);
    }
}

