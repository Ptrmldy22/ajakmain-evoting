@extends('layouts.app')

@section('title', 'Invoice ' . $transaction->invoice_code . ' — AjakMain Vote')

@section('content')
    @php
        $isPaid = $transaction->payment_status === \App\Models\Transaction::STATUS_PAID;
        $product = $transaction->product;
        $token = $transaction->ballotToken;
        $isBallotPackage = $product?->type === \App\Models\Product::TYPE_BALLOT_PACKAGE;
        $voteYieldTotal = ($product?->ballot_yield ?? 0) * max(1, $transaction->quantity);
    @endphp

    <section class="mx-auto max-w-4xl py-2">
        <div class="mb-6 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-extrabold text-slate-700 shadow-sm ring-1 ring-slate-200/80 transition hover:text-[#B01D7A] dark:bg-[#1B132B] dark:text-purple-100 dark:ring-purple-500/30 dark:hover:text-fuchsia-300">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali ke Arena Voting</span>
            </a>
            <span class="rounded-full bg-white/80 px-3.5 py-1.5 font-mono text-xs font-bold text-slate-500 ring-1 ring-slate-200/60 dark:bg-[#1B132B]/90 dark:text-purple-200/80 dark:ring-purple-500/30">
                {{ $transaction->created_at->format('d M Y, H:i') }} WIB
            </span>
        </div>

        {{-- Paid Success Banner with Mascot & Balance Confirmation --}}
        @if ($isPaid)
            <div class="mb-7 overflow-hidden rounded-[28px] bg-gradient-to-r from-[#2D1458] via-[#6A1B7A] to-[#B01D7A] p-6 text-white shadow-[0_20px_45px_-12px_rgba(106,27,122,0.45)] sm:p-8 dark:shadow-[0_20px_50px_-12px_rgba(0,0,0,0.65)]">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('images/mascot-ajakmain.png') }}" alt="Maskot AjakMain" class="animate-mascot hidden h-24 w-24 shrink-0 object-contain drop-shadow-lg sm:block">
                        <div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-400/20 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-emerald-200 ring-1 ring-emerald-300/30 backdrop-blur-sm">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Pembayaran Lunas (Paid)
                            </span>
                            <h1 class="mt-2.5 text-2xl font-extrabold sm:text-3xl">
                                Pembayaran Berhasil! +{{ number_format($voteYieldTotal, 0, ',', '.') }} Suara telah ditambahkan ke Saldo Suara kamu
                            </h1>
                            @if ($transaction->user)
                                <p class="mt-1.5 text-xs leading-relaxed text-purple-100/95 sm:text-sm">
                                    Saldo Suara akun <strong class="text-white">{{ $transaction->user->name }}</strong> saat ini:
                                    <strong class="rounded-full bg-white/20 px-2.5 py-0.5 text-white">{{ number_format($transaction->user->vote_balance, 0, ',', '.') }} suara</strong>
                                </p>
                            @endif
                        </div>
                    </div>

                    @if ($token)
                        <div class="shrink-0 rounded-[22px] bg-black/30 p-4 ring-1 ring-white/20 backdrop-blur-md">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-fuchsia-200">
                                Bukti Audit Transaksi
                            </p>
                            <div class="mt-2 flex items-center gap-3">
                                <code id="token-code-text" class="font-mono text-lg font-extrabold tracking-widest text-amber-200">
                                    {{ $token->token_code }}
                                </code>
                                <button type="button"
                                        id="copy-token-btn"
                                        data-copy-text="{{ $token->token_code }}"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-xs font-extrabold text-[#2D1458] shadow-sm transition hover:bg-amber-200">
                                    <span id="copy-token-label">Copy</span>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-white/15 pt-5">
                    <a href="{{ route('home') }}#leaderboard"
                       class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-extrabold text-[#2D1458] shadow-lg transition hover:scale-[1.02] hover:bg-amber-100">
                        <span>Gunakan Saldo untuk Vote</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        @endif

        <div class="grid min-w-0 gap-6 lg:grid-cols-12">
            {{-- Invoice Details --}}
            <div class="min-w-0 lg:col-span-7">
                <div class="rounded-[26px] border border-slate-100 bg-white p-6 shadow-[0_10px_28px_-8px_rgba(148,163,184,0.18)] transition-colors sm:p-7 dark:border-purple-500/25 dark:bg-[#1B132B] dark:shadow-[0_12px_32px_-8px_rgba(0,0,0,0.5)]">
                    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5 dark:border-purple-500/20">
                        <div>
                            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 dark:text-purple-300/60">Invoice Top-Up Saldo Suara</p>
                            <h2 class="mt-1 font-mono text-xl font-extrabold text-slate-900 dark:text-white">{{ $transaction->invoice_code }}</h2>
                        </div>

                        @if ($isPaid)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3.5 py-1.5 text-xs font-extrabold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                LUNAS (PAID)
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3.5 py-1.5 text-xs font-extrabold text-amber-800 dark:bg-amber-500/15 dark:text-amber-300">
                                <span class="h-2 w-2 animate-pulse rounded-full bg-amber-500"></span>
                                MENUNGGU PEMBAYARAN
                            </span>
                        @endif
                    </div>

                    <dl class="mt-5 space-y-4 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="font-medium text-slate-500 dark:text-purple-200/65">Nama Pembeli</dt>
                            <dd class="text-right font-bold text-slate-900 dark:text-white">{{ $transaction->buyer_name }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="font-medium text-slate-500 dark:text-purple-200/65">Email</dt>
                            <dd class="text-right font-semibold text-slate-700 dark:text-purple-100">{{ $transaction->buyer_email }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="font-medium text-slate-500 dark:text-purple-200/65">Item / Paket</dt>
                            <dd class="text-right">
                                <span class="font-bold text-slate-900 dark:text-white">{{ $product?->name }}</span>
                                <span class="ml-1.5 inline-flex rounded-full bg-purple-50 px-2.5 py-0.5 text-[11px] font-bold text-[#6A1B7A] dark:bg-purple-900/40 dark:text-fuchsia-300">
                                    {{ $isBallotPackage ? 'Paket Ballot' : 'Merch / Tiket' }}
                                </span>
                            </dd>
                        </div>

                        <div class="flex justify-between gap-4">
                            <dt class="font-medium text-slate-500 dark:text-purple-200/65">Jumlah &amp; Saldo Suara Didapat</dt>
                            <dd class="text-right font-bold text-slate-900 dark:text-white">
                                {{ $transaction->quantity }}x
                                <span class="ml-1 text-emerald-600 dark:text-emerald-400">(+{{ number_format($voteYieldTotal, 0, ',', '.') }} Suara)</span>
                            </dd>
                        </div>

                        <div class="flex items-baseline justify-between gap-4 border-t border-slate-100 pt-4 dark:border-purple-500/20">
                            <dt class="text-base font-extrabold text-slate-900 dark:text-white">Total Tagihan</dt>
                            <dd class="text-2xl font-extrabold text-[#B01D7A] dark:text-fuchsia-300">
                                Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Simulated QRIS Payment Card --}}
            <div class="min-w-0 lg:col-span-5">
                <div class="rounded-[26px] border border-slate-100 bg-white p-6 shadow-[0_10px_28px_-8px_rgba(148,163,184,0.18)] transition-colors dark:border-purple-500/25 dark:bg-[#1B132B] dark:shadow-[0_12px_32px_-8px_rgba(0,0,0,0.5)]">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4 dark:border-purple-500/20">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-wider text-[#B01D7A] dark:text-fuchsia-300">QRIS Instant Payment</p>
                            <p class="text-xs text-slate-400 dark:text-purple-200/60">AJAKMAIN x INLIFE SURABAYA</p>
                        </div>
                        <span class="rounded-full bg-[#2D1458] px-3 py-1 text-[10px] font-extrabold tracking-widest text-white dark:bg-purple-600">QRIS</span>
                    </div>

                    <div class="my-5 flex flex-col items-center">
                        <div class="relative rounded-[22px] border-2 border-dashed border-purple-200 bg-purple-50/40 p-4 dark:border-purple-500/40 dark:bg-white">
                            <svg class="h-44 w-44 text-slate-900" viewBox="0 0 120 120" fill="currentColor" aria-label="QRIS Code">
                                <rect x="8" y="8" width="32" height="32" rx="6" fill="none" stroke="currentColor" stroke-width="6"/>
                                <rect x="17" y="17" width="14" height="14" rx="3"/>
                                <rect x="80" y="8" width="32" height="32" rx="6" fill="none" stroke="currentColor" stroke-width="6"/>
                                <rect x="89" y="17" width="14" height="14" rx="3"/>
                                <rect x="8" y="80" width="32" height="32" rx="6" fill="none" stroke="currentColor" stroke-width="6"/>
                                <rect x="17" y="89" width="14" height="14" rx="3"/>
                                <rect x="48" y="10" width="8" height="8" rx="2"/>
                                <rect x="62" y="10" width="8" height="8" rx="2"/>
                                <rect x="48" y="24" width="16" height="8" rx="2"/>
                                <rect x="10" y="48" width="14" height="8" rx="2"/>
                                <rect x="32" y="48" width="12" height="8" rx="2"/>
                                <rect x="52" y="48" width="16" height="16" rx="4" class="text-[#B01D7A]"/>
                                <rect x="76" y="48" width="12" height="8" rx="2"/>
                                <rect x="96" y="48" width="14" height="8" rx="2"/>
                                <rect x="10" y="64" width="8" height="8" rx="2"/>
                                <rect x="26" y="64" width="18" height="8" rx="2"/>
                                <rect x="74" y="64" width="10" height="8" rx="2"/>
                                <rect x="92" y="64" width="18" height="8" rx="2"/>
                                <rect x="48" y="76" width="8" height="16" rx="2"/>
                                <rect x="64" y="76" width="14" height="8" rx="2"/>
                                <rect x="86" y="76" width="24" height="8" rx="2"/>
                                <rect x="64" y="92" width="12" height="18" rx="2"/>
                                <rect x="84" y="92" width="8" height="8" rx="2"/>
                                <rect x="100" y="92" width="10" height="18" rx="2"/>
                                <rect x="48" y="100" width="10" height="10" rx="2"/>
                                <rect x="84" y="104" width="10" height="6" rx="2"/>
                            </svg>

                            @if ($isPaid)
                                <div class="absolute inset-0 flex items-center justify-center rounded-[22px] bg-emerald-500/90 backdrop-blur-[1px]">
                                    <span class="rounded-full bg-white px-4 py-2 text-xs font-extrabold uppercase tracking-wider text-emerald-700 shadow">
                                        Terverifikasi Lunas
                                    </span>
                                </div>
                            @endif
                        </div>

                        <p class="mt-3 text-center text-xs font-semibold text-slate-500 dark:text-purple-200/70">
                            Nominal: <span class="font-extrabold text-slate-900 dark:text-white">Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                        </p>
                    </div>

                    @if (! $isPaid)
                        <form action="{{ route('invoice.pay', $transaction->invoice_code) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875] px-5 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-fuchsia-700/25 transition hover:scale-[1.01] hover:brightness-110">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Simulasi Konfirmasi Pembayaran (Instant Paid)</span>
                            </button>
                        </form>
                        <p class="mt-3 text-center text-[11px] leading-relaxed text-slate-400 dark:text-purple-200/55">
                            Mode demo aktif: klik tombol di atas untuk mensimulasikan pembayaran dan otomatis menambah Saldo Suara.
                        </p>
                    @else
                        <div class="rounded-2xl bg-emerald-50 p-3.5 text-center text-xs font-bold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">
                            Dibayar pada {{ $transaction->paid_at?->format('d M Y, H:i:s') }} WIB
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const copyBtn = document.getElementById('copy-token-btn');
    const copyLabel = document.getElementById('copy-token-label');
    if (copyBtn && copyLabel) {
        copyBtn.addEventListener('click', async () => {
            const code = copyBtn.dataset.copyText;
            try {
                await navigator.clipboard.writeText(code);
                copyLabel.textContent = 'Tersalin!';
                setTimeout(() => {
                    copyLabel.textContent = 'Copy';
                }, 2000);
            } catch {
                const range = document.createRange();
                const el = document.getElementById('token-code-text');
                if (el) {
                    range.selectNodeContents(el);
                    const sel = window.getSelection();
                    sel?.removeAllRanges();
                    sel?.addRange(range);
                    document.execCommand('copy');
                    copyLabel.textContent = 'Tersalin!';
                }
            }
        });
    }
});
</script>
@endpush
