<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'vote_balance',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'vote_balance' => 'integer',
        ];
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function voteLogs(): HasMany
    {
        return $this->hasMany(VoteLog::class);
    }

    public function maskedName(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];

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
