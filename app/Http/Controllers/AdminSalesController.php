<?php

namespace App\Http\Controllers;

use App\Models\BallotToken;
use App\Models\Candidate;
use App\Models\Event;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Models\VoteLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminSalesController extends Controller
{
    public function index(): View
    {
        $activeEvent = Event::query()
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->latest('id')
            ->first();

        $events = Event::query()->latest('id')->get();

        $paidQuery = Transaction::query()->where('payment_status', Transaction::STATUS_PAID);

        $totalOmzet = (int) (clone $paidQuery)->sum('total_amount');
        $totalPaidTransactions = (int) (clone $paidQuery)->count();

        $ballotOmzet = (int) Transaction::query()
            ->where('payment_status', Transaction::STATUS_PAID)
            ->whereHas('product', fn ($q) => $q->where('type', Product::TYPE_BALLOT_PACKAGE))
            ->sum('total_amount');

        $merchOmzet = (int) Transaction::query()
            ->where('payment_status', Transaction::STATUS_PAID)
            ->whereHas('product', fn ($q) => $q->where('type', Product::TYPE_MERCH_PRODUCT))
            ->sum('total_amount');

        $totalVotesDistributed = (int) BallotToken::query()->sum('vote_value');
        $redeemedVotesCount = (int) VoteLog::query()->sum('votes_cast');
        $unredeemedVotesCount = (int) User::query()->sum('vote_balance');

        $recentTransactions = Transaction::query()
            ->with(['product', 'targetCandidate', 'ballotToken.redeemedCandidate'])
            ->latest('id')
            ->limit(30)
            ->get();

        $candidates = Candidate::query()
            ->with('event')
            ->orderByDesc('total_votes')
            ->get();

        $products = Product::query()
            ->with('event')
            ->orderBy('type')
            ->orderBy('price')
            ->get();

        return view('admin.sales', [
            'activeEvent' => $activeEvent,
            'events' => $events,
            'totalOmzet' => $totalOmzet,
            'totalPaidTransactions' => $totalPaidTransactions,
            'ballotOmzet' => $ballotOmzet,
            'merchOmzet' => $merchOmzet,
            'totalVotesDistributed' => $totalVotesDistributed,
            'redeemedVotesCount' => $redeemedVotesCount,
            'unredeemedVotesCount' => $unredeemedVotesCount,
            'recentTransactions' => $recentTransactions,
            'candidates' => $candidates,
            'products' => $products,
        ]);
    }

    public function storeCandidate(Request $request): RedirectResponse
    {
        $validated = $this->validateCandidate($request);

        $eventId = $validated['event_id'] ?? Event::query()->value('id');

        if (! $eventId) {
            return redirect()->route('admin.sales')->with('error', 'Belum ada event aktif untuk menambahkan kandidat.');
        }

        $photoUrl = ! empty($validated['photo_url'])
            ? $validated['photo_url']
            : 'https://ui-avatars.com/api/?name=' . urlencode($validated['name']) . '&background=4f46e5&color=ffffff&size=400&bold=true';

        Candidate::create([
            'event_id' => $eventId,
            'candidate_number' => $validated['candidate_number'],
            'name' => $validated['name'],
            'tagline' => $validated['tagline'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'photo_url' => $photoUrl,
            'total_votes' => 0,
        ]);

        return redirect()
            ->route('admin.sales')
            ->with('success', "Kandidat #{$validated['candidate_number']} {$validated['name']} berhasil ditambahkan!");
    }

    public function updateCandidate(Request $request, Candidate $candidate): RedirectResponse
    {
        $validated = $this->validateCandidate($request);

        $photoUrl = ! empty($validated['photo_url'])
            ? $validated['photo_url']
            : ($candidate->photo_url ?: 'https://ui-avatars.com/api/?name=' . urlencode($validated['name']) . '&background=4f46e5&color=ffffff&size=400&bold=true');

        $candidate->update([
            'candidate_number' => $validated['candidate_number'],
            'name' => $validated['name'],
            'tagline' => $validated['tagline'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'photo_url' => $photoUrl,
        ]);

        return redirect()
            ->route('admin.sales')
            ->with('success', "Data kandidat #{$candidate->candidate_number} {$candidate->name} berhasil diperbarui!");
    }

    public function destroyCandidate(Candidate $candidate): RedirectResponse
    {
        $label = "#{$candidate->candidate_number} {$candidate->name}";
        $candidate->delete();

        return redirect()
            ->route('admin.sales')
            ->with('success', "Kandidat {$label} berhasil dihapus.");
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        $eventId = $validated['event_id'] ?? Event::query()->value('id');

        if (! $eventId) {
            return redirect()->route('admin.sales')->with('error', 'Belum ada event aktif untuk menambahkan produk.');
        }

        Product::create([
            'event_id' => $eventId,
            'name' => $validated['name'],
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'price' => (int) $validated['price'],
            'ballot_yield' => (int) $validated['ballot_yield'],
            'image_url' => $validated['image_url'] ?? null,
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.sales')
            ->with('success', "Produk \"{$validated['name']}\" (+{$validated['ballot_yield']} Votes) berhasil ditambahkan!");
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        $product->update([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'price' => (int) $validated['price'],
            'ballot_yield' => (int) $validated['ballot_yield'],
            'image_url' => array_key_exists('image_url', $validated) ? ($validated['image_url'] ?: null) : $product->image_url,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.sales')
            ->with('success', "Produk \"{$product->name}\" berhasil diperbarui!");
    }

    public function destroyProduct(Product $product): RedirectResponse
    {
        $name = $product->name;

        if ($product->transactions()->exists()) {
            $product->update(['is_active' => false]);

            return redirect()
                ->route('admin.sales')
                ->with('success', "Produk \"{$name}\" sudah memiliki riwayat transaksi sehingga dinonaktifkan agar data audit tetap aman.");
        }

        $product->delete();

        return redirect()
            ->route('admin.sales')
            ->with('success', "Produk \"{$name}\" berhasil dihapus.");
    }

    /**
     * Validate create/update payload for candidates.
     *
     * @return array<string, mixed>
     */
    private function validateCandidate(Request $request): array
    {
        return $request->validate([
            'event_id' => ['nullable', 'integer', 'exists:events,id'],
            'candidate_number' => ['required', 'string', 'max:10'],
            'name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'photo_url' => $this->mediaUrlRule(),
        ]);
    }

    /**
     * Validate create/update payload for products.
     *
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'event_id' => ['nullable', 'integer', 'exists:events,id'],
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:' . Product::TYPE_BALLOT_PACKAGE . ',' . Product::TYPE_MERCH_PRODUCT],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'integer', 'min:1000'],
            'ballot_yield' => ['required', 'integer', 'min:1'],
            'image_url' => $this->mediaUrlRule(),
        ]);
    }

    /**
     * Allow either absolute http(s) URLs or local public paths (e.g. /images/products/...).
     *
     * @return array<int, mixed>
     */
    private function mediaUrlRule(): array
    {
        return [
            'nullable',
            'string',
            'max:500',
            function (string $attribute, mixed $value, \Closure $fail): void {
                if (! is_string($value) || $value === '') {
                    return;
                }

                $isRelative = str_starts_with($value, '/');
                $isHttpUrl = filter_var($value, FILTER_VALIDATE_URL) !== false
                    && in_array(parse_url($value, PHP_URL_SCHEME), ['http', 'https'], true);

                if (! $isRelative && ! $isHttpUrl) {
                    $fail('URL media harus berupa link http/https atau path lokal yang diawali /.');
                }
            },
        ];
    }
}

