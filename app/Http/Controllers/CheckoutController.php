<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Services\VotingSalesService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function store(Request $request, VotingSalesService $service): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'buyer_name' => ['nullable', 'string', 'max:120'],
            'buyer_email' => ['nullable', 'email', 'max:150'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:100'],
            'target_candidate_id' => ['nullable', 'integer', 'exists:candidates,id'],
        ], [
            'product_id.required' => 'Pilih paket atau produk terlebih dahulu.',
            'buyer_email.email' => 'Format email tidak valid.',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if (! $product->is_active) {
            throw ValidationException::withMessages([
                'product_id' => 'Produk atau paket yang dipilih sedang tidak aktif.',
            ]);
        }

        $user = $request->user();

        $transaction = $service->createTransaction(
            product: $product,
            buyerName: $validated['buyer_name'] ?: $user->name,
            buyerEmail: $validated['buyer_email'] ?: $user->email,
            quantity: (int) ($validated['quantity'] ?? 1),
            targetCandidateId: isset($validated['target_candidate_id'])
                ? (int) $validated['target_candidate_id']
                : null,
            user: $user
        );

        return redirect()->route('invoice.show', $transaction->invoice_code);
    }

    public function show(string $invoiceCode): View
    {
        $transaction = Transaction::query()
            ->where('invoice_code', $invoiceCode)
            ->with(['user', 'product.event', 'targetCandidate', 'ballotToken'])
            ->firstOrFail();

        return view('checkout.invoice', [
            'transaction' => $transaction,
        ]);
    }

    public function pay(string $invoiceCode, VotingSalesService $service): RedirectResponse
    {
        $transaction = Transaction::query()
            ->where('invoice_code', $invoiceCode)
            ->firstOrFail();

        $token = $service->confirmPayment($transaction);
        $transaction->refresh();

        return redirect()
            ->route('invoice.show', $transaction->invoice_code)
            ->with('success', "Pembayaran Berhasil! +{$token->vote_value} Suara telah ditambahkan ke Saldo Suara kamu.");
    }
}
