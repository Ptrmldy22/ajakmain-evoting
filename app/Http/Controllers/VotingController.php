<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\VoteLog;
use App\Services\VotingSalesService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VotingController extends Controller
{
    public function index(): View
    {
        $event = Event::query()
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->latest('id')
            ->first();

        $candidates = collect();
        $ballotPackages = collect();
        $merchProducts = collect();
        $recentSupporters = collect();
        $totalVotesCast = 0;

        if ($event) {
            $candidates = $event->candidates()
                ->orderByDesc('total_votes')
                ->orderBy('candidate_number')
                ->get();

            $totalVotesCast = (int) $candidates->sum('total_votes');

            $ballotPackages = $event->products()
                ->active()
                ->ballotPackages()
                ->orderBy('price')
                ->get();

            $merchProducts = $event->products()
                ->active()
                ->merchProducts()
                ->orderBy('price')
                ->get();

            $recentSupporters = VoteLog::query()
                ->where('event_id', $event->id)
                ->with(['user', 'candidate'])
                ->latest('id')
                ->limit(8)
                ->get();
        }

        return view('voting.index', [
            'event' => $event,
            'candidates' => $candidates,
            'ballotPackages' => $ballotPackages,
            'merchProducts' => $merchProducts,
            'recentSupporters' => $recentSupporters,
            'totalVotesCast' => $totalVotesCast,
        ]);
    }

    public function vote(Request $request, VotingSalesService $service): RedirectResponse
    {
        $validated = $request->validate([
            'candidate_id' => ['required', 'integer', 'exists:candidates,id'],
            'votes' => ['required', 'integer', 'min:1'],
        ], [
            'candidate_id.required' => 'Pilih kandidat yang ingin kamu dukung.',
            'candidate_id.exists' => 'Kandidat tidak ditemukan.',
            'votes.required' => 'Masukkan jumlah suara.',
            'votes.min' => 'Jumlah suara minimal 1.',
        ]);

        $voteLog = $service->castVote(
            $request->user(),
            (int) $validated['candidate_id'],
            (int) $validated['votes']
        );

        $candidateName = $voteLog->candidate?->name ?? 'Kandidat';

        return redirect()
            ->route('home')
            ->with('success', "Berhasil! +{$voteLog->votes_cast} suara telah dikirim untuk {$candidateName}.");
    }

    public function redeem(Request $request, VotingSalesService $service): RedirectResponse
    {
        $validated = $request->validate([
            'token_code' => ['required', 'string', 'max:32'],
            'candidate_id' => ['required', 'integer', 'exists:candidates,id'],
        ]);

        $token = $service->redeemToken(
            $validated['token_code'],
            (int) $validated['candidate_id']
        );

        $candidateName = $token->redeemedCandidate?->name ?? 'Kandidat';

        return redirect()
            ->route('home')
            ->with('success', "Token {$token->token_code} berhasil ditukar! +{$token->vote_value} suara telah ditambahkan untuk {$candidateName}.");
    }
}
