<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'banner_url',
        'status',
        'starts_at',
        'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function ballotTokens(): HasMany
    {
        return $this->hasMany(BallotToken::class);
    }

    public function voteLogs(): HasMany
    {
        return $this->hasMany(VoteLog::class);
    }

    public function isVotingOpen(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        $now = now();

        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false;
        }

        if ($this->ends_at && $now->gt($this->ends_at)) {
            return false;
        }

        return true;
    }

    public function formattedPeriod(): ?string
    {
        if (! $this->starts_at && ! $this->ends_at) {
            return null;
        }

        $formatDate = static function (CarbonInterface $dt): string {
            $months = [
                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
            ];

            return $dt->day . ' ' . $months[$dt->month] . ' ' . $dt->year;
        };

        if ($this->starts_at && $this->ends_at) {
            return $formatDate($this->starts_at) . ' – ' . $formatDate($this->ends_at);
        }

        return $this->starts_at
            ? 'Mulai ' . $formatDate($this->starts_at)
            : 'Sampai ' . $formatDate($this->ends_at);
    }
}
