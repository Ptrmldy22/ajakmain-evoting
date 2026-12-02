<?php

namespace App\Services;

use App\Models\BallotToken;
use App\Models\Candidate;
use App\Models\Event;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Models\VoteLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class VotingSalesService
{
    /**
     * Create a new pending transaction with a unique invoice code.
     */
    public function createTransaction(
        Product $product,
        string $buyerName,
        string $buyerEmail,
        int $quantity = 1,
        ?int $targetCandidateId = null,
        ?User $user = null
    ): Transaction {
        $quantity = max(1, $quantity);
        $totalAmount = $product->price * $quantity;

        if ($targetCandidateId !== null) {
            $candidate = Candidate::whereKey($targetCandidateId)
                ->where('event_id', $product->event_id)
                ->first();

            if (! $candidate) {
                $targetCandidateId = null;
            }
        }

        return Transaction::create([
            'user_id' => $user?->id,
            'invoice_code' => $this->generateUniqueInvoiceCode(),
            'buyer_name' => $buyerName,
            'buyer_email' => $buyerEmail,
            'product_id' => $product->id,
            'target_candidate_id' => $targetCandidateId,
            'quantity' => $quantity,
            'total_amount' => $totalAmount,
            'payment_status' => Transaction::STATUS_PENDING,
        ]);
    }

    /**
     * Confirm payment for a transaction inside a pessimistic database transaction.
     * Credits earned votes to the buyer's vote_balance and records an audit BallotToken.
     */
    public function confirmPayment(Transaction $transaction): BallotToken
    {
        return DB::transaction(function () use ($transaction): BallotToken {
            $lockedTransaction = Transaction::whereKey($transaction->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTransaction->payment_status === Transaction::STATUS_PAID && $lockedTransaction->ballotToken) {
                return $lockedTransaction->ballotToken;
            }

            $product = Product::findOrFail($lockedTransaction->product_id);
            $earnedVotes = $product->ballot_yield * max(1, $lockedTransaction->quantity);
            $now = now();

            $lockedTransaction->update([
                'payment_status' => Transaction::STATUS_PAID,
                'paid_at' => $now,
            ]);

            $creditedToBalance = false;

            if ($lockedTransaction->user_id !== null) {
                $lockedUser = User::whereKey($lockedTransaction->user_id)
                    ->lockForUpdate()
                    ->first();

                if ($lockedUser) {
                    $lockedUser->increment('vote_balance', $earnedVotes);
                    $creditedToBalance = true;
                }
            }

            return BallotToken::create([
                'transaction_id' => $lockedTransaction->id,
                'event_id' => $product->event_id,
                'token_code' => $this->generateUniqueTokenCode(),
                'vote_value' => $earnedVotes,
                'is_redeemed' => $creditedToBalance,
                'redeemed_candidate_id' => null,
                'redeemed_at' => $creditedToBalance ? $now : null,
            ]);
        });
    }

    /**
     * Cast votes for a candidate from the user's Saldo Suara (vote_balance).
     */
    public function castVote(User $user, int $candidateId, int $amount): VoteLog
    {
        if ($amount < 1) {
            throw ValidationException::withMessages([
                'votes' => 'Jumlah suara minimal 1.',
            ]);
        }

        return DB::transaction(function () use ($user, $candidateId, $amount): VoteLog {
            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedUser->vote_balance < $amount) {
                throw ValidationException::withMessages([
                    'votes' => "Saldo Suara tidak mencukupi. Saldo kamu saat ini {$lockedUser->vote_balance} suara.",
                ]);
            }

            $candidate = Candidate::whereKey($candidateId)
                ->lockForUpdate()
                ->first();

            if (! $candidate) {
                throw ValidationException::withMessages([
                    'candidate_id' => 'Kandidat tujuan tidak ditemukan.',
                ]);
            }

            $event = Event::find($candidate->event_id);

            if (! $event || ! $event->isVotingOpen()) {
                throw ValidationException::withMessages([
                    'candidate_id' => 'Periode voting belum dimulai atau sudah berakhir.',
                ]);
            }

            $lockedUser->decrement('vote_balance', $amount);
            $candidate->increment('total_votes', $amount);

            return VoteLog::create([
                'user_id' => $lockedUser->id,
                'event_id' => $candidate->event_id,
                'candidate_id' => $candidate->id,
                'votes_cast' => $amount,
            ])->load(['user', 'candidate', 'event']);
        });
    }

    /**
     * Legacy helper: Redeem an unredeemed ballot token for a specific candidate.
     */
    public function redeemToken(string $tokenCode, int $candidateId): BallotToken
    {
        $normalizedCode = strtoupper(trim($tokenCode));

        return DB::transaction(function () use ($normalizedCode, $candidateId): BallotToken {
            $token = BallotToken::where('token_code', $normalizedCode)
                ->lockForUpdate()
                ->first();

            if (! $token) {
                throw ValidationException::withMessages([
                    'token_code' => 'Kode token tidak ditemukan.',
                ]);
            }

            if ($token->is_redeemed) {
                throw ValidationException::withMessages([
                    'token_code' => 'Token ini sudah pernah digunakan.',
                ]);
            }

            $candidate = Candidate::whereKey($candidateId)
                ->lockForUpdate()
                ->first();

            if (! $candidate || $candidate->event_id !== $token->event_id) {
                throw ValidationException::withMessages([
                    'candidate_id' => 'Kandidat tidak valid untuk token ini.',
                ]);
            }

            $token->update([
                'is_redeemed' => true,
                'redeemed_candidate_id' => $candidate->id,
                'redeemed_at' => now(),
            ]);

            $candidate->increment('total_votes', $token->vote_value);

            return $token->fresh(['redeemedCandidate', 'event', 'transaction']);
        });
    }

    private function generateUniqueTokenCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $partOne = '';
            $partTwo = '';

            for ($i = 0; $i < 4; $i++) {
                $partOne .= $alphabet[random_int(0, strlen($alphabet) - 1)];
                $partTwo .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }

            $code = "AJK-{$partOne}-{$partTwo}";
        } while (BallotToken::where('token_code', $code)->exists());

        return $code;
    }

    private function generateUniqueInvoiceCode(): string
    {
        $datePrefix = now()->format('Ymd');

        do {
            $suffix = strtoupper(Str::random(4));
            $invoiceCode = "INV-AJK-{$datePrefix}-{$suffix}";
        } while (Transaction::where('invoice_code', $invoiceCode)->exists());

        return $invoiceCode;
    }
}
