@extends('layouts.app')

@section('title', 'Demo Sales & Analytics Dashboard — AjakMain Vote')

@section('content')
    @php
        $ballotShare = $totalOmzet > 0 ? round(($ballotOmzet / $totalOmzet) * 100, 1) : 0;
        $merchShare = $totalOmzet > 0 ? round(($merchOmzet / $totalOmzet) * 100, 1) : 0;
    @endphp

    <section class="min-w-0 space-y-7">
        {{-- Hero Header with Mascot --}}
        <div class="relative overflow-hidden rounded-[28px] bg-gradient-to-r from-[#2D1458] via-[#6A1B7A] to-[#B01D7A] p-6 text-white shadow-[0_18px_40px_-12px_rgba(106,27,122,0.45)] sm:p-7 dark:shadow-[0_20px_50px_-12px_rgba(0,0,0,0.65)]">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/mascot-ajakmain.png') }}" alt="Maskot AjakMain" class="animate-mascot hidden h-20 w-20 shrink-0 object-contain drop-shadow-md sm:block">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-white ring-1 ring-white/15">
                            Evaluator Mode &bull; Direct Access
                        </span>
                        <h1 class="mt-2 text-xl font-extrabold tracking-tight sm:text-2xl">
                            Demo Sales &amp; Conversion Analytics Dashboard
                        </h1>
                        <p class="mt-1 text-xs text-purple-100/90 sm:text-sm">
                            Pantau dampak penjualan Paket Ballot &amp; Merchandise terhadap distribusi suara secara real-time.
                        </p>
                    </div>
                </div>
                <a href="{{ route('home') }}"
                   class="inline-flex shrink-0 items-center gap-2 self-start rounded-full bg-white px-5 py-2.5 text-xs font-extrabold text-[#2D1458] shadow-md transition hover:bg-amber-200 sm:self-center">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    <span>Kembali ke Arena Voting</span>
                </a>
            </div>
        </div>

        {{-- KPI Sparkline Cards --}}
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-[24px] border border-slate-100 bg-white p-5 shadow-[0_8px_24px_-6px_rgba(148,163,184,0.16)] transition-colors dark:border-purple-500/25 dark:bg-[#1B132B] dark:shadow-[0_12px_28px_-6px_rgba(0,0,0,0.45)]">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-purple-300/60">Total Omzet (Rp)</p>
                <p class="mt-2 text-2xl font-extrabold text-slate-900 dark:text-white">
                    Rp{{ number_format($totalOmzet, 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs font-bold text-emerald-600 dark:text-emerald-400">Akumulasi transaksi lunas</p>
            </div>

            <div class="rounded-[24px] border border-slate-100 bg-white p-5 shadow-[0_8px_24px_-6px_rgba(148,163,184,0.16)] transition-colors dark:border-purple-500/25 dark:bg-[#1B132B] dark:shadow-[0_12px_28px_-6px_rgba(0,0,0,0.45)]">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-purple-300/60">Total Transaksi Sukses</p>
                <p class="mt-2 text-2xl font-extrabold text-[#B01D7A] dark:text-fuchsia-300">
                    {{ number_format($totalPaidTransactions, 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs font-semibold text-slate-500 dark:text-purple-200/70">Pembayaran terkonfirmasi (Paid)</p>
            </div>

            <div class="rounded-[24px] border border-slate-100 bg-white p-5 shadow-[0_8px_24px_-6px_rgba(148,163,184,0.16)] transition-colors dark:border-purple-500/25 dark:bg-[#1B132B] dark:shadow-[0_12px_28px_-6px_rgba(0,0,0,0.45)]">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-purple-300/60">Paket Ballot vs Produk/Merch</p>
                <div class="mt-2 space-y-1">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-[#6A1B7A] dark:text-fuchsia-300">Ballot ({{ $ballotShare }}%)</span>
                        <span class="text-slate-900 dark:text-white">Rp{{ number_format($ballotOmzet, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-emerald-600 dark:text-emerald-400">Merch ({{ $merchShare }}%)</span>
                        <span class="text-slate-900 dark:text-white">Rp{{ number_format($merchOmzet, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="mt-3 flex h-2.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-purple-950/70">
                    <div class="bg-gradient-to-r from-[#6D1B7B] to-[#C21875]" style="width: {{ $ballotShare }}%"></div>
                    <div class="bg-emerald-400" style="width: {{ $merchShare }}%"></div>
                </div>
            </div>

            <div class="rounded-[24px] border border-slate-100 bg-white p-5 shadow-[0_8px_24px_-6px_rgba(148,163,184,0.16)] transition-colors dark:border-purple-500/25 dark:bg-[#1B132B] dark:shadow-[0_12px_28px_-6px_rgba(0,0,0,0.45)]">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-purple-300/60">Total Suara Terdistribusi</p>
                <p class="mt-2 text-2xl font-extrabold text-slate-900 dark:text-white">
                    {{ number_format($totalVotesDistributed, 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs font-semibold text-slate-500 dark:text-purple-200/70">
                    <span class="text-emerald-600 dark:text-emerald-400">{{ number_format($redeemedVotesCount, 0, ',', '.') }} redeemed</span>
                    &bull;
                    <span class="text-amber-600 dark:text-amber-400">{{ number_format($unredeemedVotesCount, 0, ',', '.') }} belum ditukar</span>
                </p>
            </div>
        </div>

        {{-- Quick Add Forms --}}
        <div class="grid min-w-0 gap-6 lg:grid-cols-2">
            {{-- Add Candidate Form --}}
            <div class="min-w-0 rounded-[26px] border border-slate-100 bg-white p-5 shadow-[0_8px_24px_-6px_rgba(148,163,184,0.16)] transition-colors sm:p-6 dark:border-purple-500/25 dark:bg-[#1B132B] dark:shadow-[0_12px_28px_-6px_rgba(0,0,0,0.45)]">
                <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Tambah Kandidat Baru</h2>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-purple-200/70">Kandidat langsung tampil di Live Leaderboard homepage.</p>

                <form action="{{ route('admin.candidates.store') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="cand_number" class="block text-xs font-bold text-slate-700 dark:text-purple-100">No. Urut</label>
                            <input id="cand_number" name="candidate_number" type="text" required placeholder="07"
                                   class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 font-mono text-sm font-bold text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white dark:placeholder-purple-300/40 dark:focus:border-fuchsia-400 dark:focus:bg-white/10">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="cand_name" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Nama Kandidat / Tim</label>
                            <input id="cand_name" name="name" type="text" required placeholder="Contoh: Surabaya Indie Makers"
                                   class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white dark:placeholder-purple-300/40 dark:focus:border-fuchsia-400 dark:focus:bg-white/10">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="cand_tagline" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Tagline</label>
                            <input id="cand_tagline" name="tagline" type="text" placeholder="Kreator Muda Surabaya"
                                   class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white dark:placeholder-purple-300/40 dark:focus:border-fuchsia-400 dark:focus:bg-white/10">
                        </div>
                        <div>
                            <label for="cand_photo" class="block text-xs font-bold text-slate-700 dark:text-purple-100">URL Foto (Opsional)</label>
                            <input id="cand_photo" name="photo_url" type="text" placeholder="https://images.unsplash.com/..."
                                   class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white dark:placeholder-purple-300/40 dark:focus:border-fuchsia-400 dark:focus:bg-white/10">
                        </div>
                    </div>

                    <div>
                        <label for="cand_bio" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Bio Singkat</label>
                        <textarea id="cand_bio" name="bio" rows="2" placeholder="Profil singkat karya atau komunitas..."
                                  class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white dark:placeholder-purple-300/40 dark:focus:border-fuchsia-400 dark:focus:bg-white/10"></textarea>
                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875] px-6 py-2.5 text-sm font-extrabold text-white shadow-md shadow-fuchsia-700/25 transition hover:scale-[1.01] hover:brightness-110">
                        + Tambah Kandidat
                    </button>
                </form>
            </div>

            {{-- Add Product Form --}}
            <div class="min-w-0 rounded-[26px] border border-slate-100 bg-white p-5 shadow-[0_8px_24px_-6px_rgba(148,163,184,0.16)] transition-colors sm:p-6 dark:border-purple-500/25 dark:bg-[#1B132B] dark:shadow-[0_12px_28px_-6px_rgba(0,0,0,0.45)]">
                <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Tambah Produk / Paket Ballot</h2>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-purple-200/70">Tambahkan paket voting langsung atau merchandise berhadiah token.</p>

                <form action="{{ route('admin.products.store') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="prod_name" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Nama Produk / Paket</label>
                            <input id="prod_name" name="name" type="text" required placeholder="Contoh: Jersey Edisi Terbatas"
                                   class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white dark:placeholder-purple-300/40 dark:focus:border-fuchsia-400 dark:focus:bg-white/10">
                        </div>
                        <div>
                            <label for="prod_type" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Tipe Channel</label>
                            <select id="prod_type" name="type" required
                                    class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-semibold text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-[#231938] dark:text-white dark:focus:border-fuchsia-400">
                                <option value="merch_product">Merch / Event Ticket (Dapat Token)</option>
                                <option value="ballot_package">Paket Ballot (Vote Langsung)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="prod_price" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Harga (Rp)</label>
                            <input id="prod_price" name="price" type="number" min="1000" step="500" required placeholder="50000"
                                   class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-bold text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white dark:placeholder-purple-300/40 dark:focus:border-fuchsia-400 dark:focus:bg-white/10">
                        </div>
                        <div>
                            <label for="prod_yield" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Nilai Suara (Votes)</label>
                            <input id="prod_yield" name="ballot_yield" type="number" min="1" required placeholder="40"
                                   class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-bold text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white dark:placeholder-purple-300/40 dark:focus:border-fuchsia-400 dark:focus:bg-white/10">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="prod_image" class="block text-xs font-bold text-slate-700 dark:text-purple-100">URL Gambar (Opsional)</label>
                            <input id="prod_image" name="image_url" type="text" placeholder="https://images.unsplash.com/..."
                                   class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white dark:placeholder-purple-300/40 dark:focus:border-fuchsia-400 dark:focus:bg-white/10">
                        </div>
                        <div>
                            <label for="prod_desc" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Deskripsi Singkat</label>
                            <input id="prod_desc" name="description" type="text" placeholder="Keterangan produk/paket"
                                   class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white dark:placeholder-purple-300/40 dark:focus:border-fuchsia-400 dark:focus:bg-white/10">
                        </div>
                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875] px-6 py-2.5 text-sm font-extrabold text-white shadow-md shadow-fuchsia-700/25 transition hover:scale-[1.01] hover:brightness-110">
                        + Tambah Produk
                    </button>
                </form>
            </div>
        </div>

        {{-- Manage Candidates & Products Tables --}}
        <div class="grid min-w-0 gap-6">
            {{-- Manage Candidates Table --}}
            <div class="min-w-0 overflow-hidden rounded-[26px] border border-slate-100 bg-white shadow-[0_8px_24px_-6px_rgba(148,163,184,0.16)] transition-colors dark:border-purple-500/25 dark:bg-[#1B132B] dark:shadow-[0_12px_28px_-6px_rgba(0,0,0,0.45)]">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-6 py-5 dark:border-purple-500/20">
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Kelola Daftar Kandidat</h2>
                        <p class="text-xs text-slate-500 dark:text-purple-200/70">Edit profil kandidat atau hapus peserta dari leaderboard</p>
                    </div>
                    <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-extrabold text-[#6A1B7A] dark:bg-purple-900/40 dark:text-fuchsia-300">
                        {{ $candidates->count() }} Kandidat
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-sm dark:divide-purple-500/20">
                        <thead class="bg-slate-50/70 text-[11px] font-extrabold uppercase tracking-wider text-slate-400 dark:bg-white/5 dark:text-purple-300/60">
                            <tr>
                                <th class="px-6 py-3.5">No. Urut</th>
                                <th class="px-6 py-3.5">Kandidat</th>
                                <th class="px-6 py-3.5">Total Suara</th>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white dark:divide-purple-500/15 dark:bg-transparent">
                            @forelse ($candidates as $cand)
                                <tr class="transition hover:bg-purple-50/40 dark:hover:bg-white/5">
                                    <td class="whitespace-nowrap px-6 py-4 font-mono text-xs font-extrabold text-[#B01D7A] dark:text-fuchsia-300">
                                        NO. {{ $cand->candidate_number }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $cand->photo_url }}" alt="{{ $cand->name }}" class="h-11 w-11 shrink-0 rounded-xl object-cover ring-1 ring-slate-200 dark:ring-purple-500/30">
                                            <div class="min-w-0">
                                                <p class="font-bold text-slate-900 dark:text-white">{{ $cand->name }}</p>
                                                <p class="truncate max-w-md text-xs text-slate-500 dark:text-purple-200/70">{{ $cand->tagline ?: '-' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 font-extrabold text-slate-900 dark:text-white">
                                        {{ number_format($cand->total_votes, 0, ',', '.') }} suara
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <button type="button"
                                                    data-open-edit-candidate
                                                    data-update-url="{{ route('admin.candidates.update', $cand) }}"
                                                    data-number="{{ $cand->candidate_number }}"
                                                    data-name="{{ $cand->name }}"
                                                    data-tagline="{{ $cand->tagline }}"
                                                    data-bio="{{ $cand->bio }}"
                                                    data-photo="{{ $cand->photo_url }}"
                                                    class="rounded-full bg-purple-50 px-3.5 py-1.5 text-xs font-extrabold text-[#6A1B7A] transition hover:bg-purple-100 dark:bg-purple-900/40 dark:text-fuchsia-300 dark:hover:bg-purple-800/50">
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.candidates.destroy', $cand) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus kandidat #{{ $cand->candidate_number }} {{ addslashes($cand->name) }}? Riwayat suara untuk kandidat ini juga akan dihapus.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="rounded-full bg-rose-50 px-3.5 py-1.5 text-xs font-extrabold text-rose-600 transition hover:bg-rose-100 dark:bg-rose-500/15 dark:text-rose-300 dark:hover:bg-rose-500/25">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-500 dark:text-purple-200/60">Belum ada kandidat terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Manage Products Table --}}
            <div class="min-w-0 overflow-hidden rounded-[26px] border border-slate-100 bg-white shadow-[0_8px_24px_-6px_rgba(148,163,184,0.16)] transition-colors dark:border-purple-500/25 dark:bg-[#1B132B] dark:shadow-[0_12px_28px_-6px_rgba(0,0,0,0.45)]">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-6 py-5 dark:border-purple-500/20">
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Kelola Paket Ballot &amp; Produk</h2>
                        <p class="text-xs text-slate-500 dark:text-purple-200/70">Edit harga, bonus suara, status aktif, atau hapus item yang belum memiliki transaksi</p>
                    </div>
                    <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-extrabold text-[#6A1B7A] dark:bg-purple-900/40 dark:text-fuchsia-300">
                        {{ $products->count() }} Produk
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-sm dark:divide-purple-500/20">
                        <thead class="bg-slate-50/70 text-[11px] font-extrabold uppercase tracking-wider text-slate-400 dark:bg-white/5 dark:text-purple-300/60">
                            <tr>
                                <th class="px-6 py-3.5">Produk / Paket</th>
                                <th class="px-6 py-3.5">Channel</th>
                                <th class="px-6 py-3.5">Harga &amp; Suara</th>
                                <th class="px-6 py-3.5">Status</th>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white dark:divide-purple-500/15 dark:bg-transparent">
                            @forelse ($products as $prod)
                                <tr class="transition hover:bg-purple-50/40 dark:hover:bg-white/5">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @if ($prod->image_url)
                                                <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" class="h-11 w-11 shrink-0 rounded-xl object-cover ring-1 ring-slate-200 dark:ring-purple-500/30">
                                            @else
                                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#6D1B7B] to-[#C21875] text-xs font-extrabold text-white">
                                                    +{{ $prod->ballot_yield }}
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="font-bold text-slate-900 dark:text-white">{{ $prod->name }}</p>
                                                <p class="truncate max-w-md text-xs text-slate-500 dark:text-purple-200/70">{{ $prod->description ?: '-' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase {{ $prod->type === \App\Models\Product::TYPE_BALLOT_PACKAGE ? 'bg-purple-50 text-[#6A1B7A] dark:bg-purple-900/40 dark:text-fuchsia-300' : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' }}">
                                            {{ $prod->type === \App\Models\Product::TYPE_BALLOT_PACKAGE ? 'Paket Ballot' : 'Partner / Tiket' }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <p class="font-extrabold text-slate-900 dark:text-white">Rp{{ number_format($prod->price, 0, ',', '.') }}</p>
                                        <p class="text-xs font-bold text-emerald-600 dark:text-emerald-400">+{{ number_format($prod->ballot_yield, 0, ',', '.') }} Suara</p>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($prod->is_active)
                                            <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-[11px] font-extrabold text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">Aktif</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-[11px] font-extrabold text-slate-600 dark:bg-white/10 dark:text-slate-300">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <button type="button"
                                                    data-open-edit-product
                                                    data-update-url="{{ route('admin.products.update', $prod) }}"
                                                    data-name="{{ $prod->name }}"
                                                    data-type="{{ $prod->type }}"
                                                    data-price="{{ $prod->price }}"
                                                    data-yield="{{ $prod->ballot_yield }}"
                                                    data-image="{{ $prod->image_url }}"
                                                    data-description="{{ $prod->description }}"
                                                    data-active="{{ $prod->is_active ? '1' : '0' }}"
                                                    class="rounded-full bg-purple-50 px-3.5 py-1.5 text-xs font-extrabold text-[#6A1B7A] transition hover:bg-purple-100 dark:bg-purple-900/40 dark:text-fuchsia-300 dark:hover:bg-purple-800/50">
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.products.destroy', $prod) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus produk {{ addslashes($prod->name) }}? Jika sudah ada transaksi, produk akan dinonaktifkan.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="rounded-full bg-rose-50 px-3.5 py-1.5 text-xs font-extrabold text-rose-600 transition hover:bg-rose-100 dark:bg-rose-500/15 dark:text-rose-300 dark:hover:bg-rose-500/25">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500 dark:text-purple-200/60">Belum ada produk terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Recent Transactions Table --}}
        <div class="min-w-0 overflow-hidden rounded-[26px] border border-slate-100 bg-white shadow-[0_8px_24px_-6px_rgba(148,163,184,0.16)] transition-colors dark:border-purple-500/25 dark:bg-[#1B132B] dark:shadow-[0_12px_28px_-6px_rgba(0,0,0,0.45)]">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5 dark:border-purple-500/20">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Riwayat Transaksi &amp; Token Audit</h2>
                    <p class="text-xs text-slate-500 dark:text-purple-200/70">30 transaksi terbaru beserta status pembayaran dan kode token voting</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-sm dark:divide-purple-500/20">
                    <thead class="bg-slate-50/70 text-[11px] font-extrabold uppercase tracking-wider text-slate-400 dark:bg-white/5 dark:text-purple-300/60">
                        <tr>
                            <th class="px-6 py-3.5">Invoice</th>
                            <th class="px-6 py-3.5">Pembeli</th>
                            <th class="px-6 py-3.5">Produk / Channel</th>
                            <th class="px-6 py-3.5">Kandidat</th>
                            <th class="px-6 py-3.5">Total</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5">Kode Token</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white dark:divide-purple-500/15 dark:bg-transparent">
                        @forelse ($recentTransactions as $tx)
                            <tr class="transition hover:bg-purple-50/40 dark:hover:bg-white/5">
                                <td class="whitespace-nowrap px-6 py-4 font-mono text-xs font-bold">
                                    <a href="{{ route('invoice.show', $tx->invoice_code) }}" class="text-[#B01D7A] hover:underline dark:text-fuchsia-300">
                                        {{ $tx->invoice_code }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-900 dark:text-white">{{ $tx->buyer_name }}</p>
                                    <p class="text-xs text-slate-400 dark:text-purple-200/55">{{ $tx->buyer_email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900 dark:text-white">{{ $tx->product?->name }} ({{ $tx->quantity }}x)</p>
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase {{ $tx->product?->type === \App\Models\Product::TYPE_BALLOT_PACKAGE ? 'bg-purple-50 text-[#6A1B7A] dark:bg-purple-900/40 dark:text-fuchsia-300' : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' }}">
                                        {{ $tx->product?->type === \App\Models\Product::TYPE_BALLOT_PACKAGE ? 'Ballot Package' : 'Merch / Ticket' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs font-semibold text-slate-700 dark:text-purple-100">
                                    @php
                                        $candidate = $tx->ballotToken?->redeemedCandidate ?? $tx->targetCandidate;
                                    @endphp
                                    @if ($candidate)
                                        No. {{ $candidate->candidate_number }} — {{ $candidate->name }}
                                    @else
                                        <span class="italic text-slate-400 dark:text-purple-300/45">Belum dipilih</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 font-extrabold text-slate-900 dark:text-white">
                                    Rp{{ number_format($tx->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    @if ($tx->payment_status === \App\Models\Transaction::STATUS_PAID)
                                        <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-[11px] font-extrabold text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">
                                            PAID
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-[11px] font-extrabold text-amber-800 dark:bg-amber-500/20 dark:text-amber-300">
                                            PENDING
                                        </span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    @if ($tx->ballotToken)
                                        <div class="flex flex-col gap-1">
                                            <code class="font-mono text-xs font-bold text-slate-900 dark:text-amber-200">{{ $tx->ballotToken->token_code }}</code>
                                            <span class="text-[11px] font-bold {{ $tx->ballotToken->is_redeemed ? 'text-[#B01D7A] dark:text-fuchsia-300' : 'text-amber-600 dark:text-amber-400' }}">
                                                {{ $tx->ballotToken->is_redeemed ? 'Redeemed (+' . $tx->ballotToken->vote_value . ')' : 'Unredeemed (+' . $tx->ballotToken->vote_value . ')' }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400 dark:text-purple-300/45">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-500 dark:text-purple-200/60">Belum ada transaksi tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Modal Edit Kandidat --}}
    <div id="edit-candidate-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/65 p-4 backdrop-blur-sm">
        <div class="w-full max-w-lg rounded-[28px] border border-white bg-white shadow-2xl dark:border-purple-500/30 dark:bg-[#1B132B]">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4 dark:border-purple-500/20">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">Edit Data Kandidat</h3>
                    <p class="text-xs text-slate-500 dark:text-purple-200/70">Perubahan langsung tampil di Peringkat &amp; Nominasi Kandidat</p>
                </div>
                <button type="button" data-close-admin-modal="edit-candidate-modal" class="rounded-full p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-white/10">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="edit-candidate-form" method="POST" class="space-y-4 p-6">
                @csrf
                @method('PUT')
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="edit-cand-number" class="block text-xs font-bold text-slate-700 dark:text-purple-100">No. Urut</label>
                        <input id="edit-cand-number" name="candidate_number" type="text" required
                               class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 font-mono text-sm font-bold text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="edit-cand-name" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Nama Kandidat / Tim</label>
                        <input id="edit-cand-name" name="name" type="text" required
                               class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="edit-cand-tagline" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Tagline</label>
                        <input id="edit-cand-tagline" name="tagline" type="text"
                               class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white">
                    </div>
                    <div>
                        <label for="edit-cand-photo" class="block text-xs font-bold text-slate-700 dark:text-purple-100">URL Foto</label>
                        <input id="edit-cand-photo" name="photo_url" type="text"
                               class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white">
                    </div>
                </div>

                <div>
                    <label for="edit-cand-bio" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Bio Singkat</label>
                    <textarea id="edit-cand-bio" name="bio" rows="3"
                              class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" data-close-admin-modal="edit-candidate-modal"
                            class="rounded-full border border-slate-200 px-5 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50 dark:border-purple-500/30 dark:text-purple-200 dark:hover:bg-white/5">
                        Batal
                    </button>
                    <button type="submit"
                            class="rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875] px-6 py-2.5 text-xs font-extrabold text-white shadow-md hover:brightness-110">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Produk --}}
    <div id="edit-product-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/65 p-4 backdrop-blur-sm">
        <div class="w-full max-w-lg rounded-[28px] border border-white bg-white shadow-2xl dark:border-purple-500/30 dark:bg-[#1B132B]">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4 dark:border-purple-500/20">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">Edit Produk / Paket Ballot</h3>
                    <p class="text-xs text-slate-500 dark:text-purple-200/70">Sesuaikan harga, bonus suara, atau visibilitas di toko</p>
                </div>
                <button type="button" data-close-admin-modal="edit-product-modal" class="rounded-full p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-white/10">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="edit-product-form" method="POST" class="space-y-4 p-6">
                @csrf
                @method('PUT')
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="edit-prod-name" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Nama Produk / Paket</label>
                        <input id="edit-prod-name" name="name" type="text" required
                               class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white">
                    </div>
                    <div>
                        <label for="edit-prod-type" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Tipe Channel</label>
                        <select id="edit-prod-type" name="type" required
                                class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-semibold text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-[#231938] dark:text-white">
                            <option value="merch_product">Partner / Tiket Event</option>
                            <option value="ballot_package">Paket Ballot (Vote Langsung)</option>
                        </select>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="edit-prod-price" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Harga (Rp)</label>
                        <input id="edit-prod-price" name="price" type="number" min="1000" step="500" required
                               class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-bold text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white">
                    </div>
                    <div>
                        <label for="edit-prod-yield" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Nilai Suara (Votes)</label>
                        <input id="edit-prod-yield" name="ballot_yield" type="number" min="1" required
                               class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-bold text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white">
                    </div>
                </div>

                <div>
                    <label for="edit-prod-image" class="block text-xs font-bold text-slate-700 dark:text-purple-100">URL / Path Gambar</label>
                    <input id="edit-prod-image" name="image_url" type="text"
                           class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white">
                </div>

                <div>
                    <label for="edit-prod-desc" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Deskripsi Singkat</label>
                    <textarea id="edit-prod-desc" name="description" rows="2"
                              class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white"></textarea>
                </div>

                <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-purple-100">
                    <input id="edit-prod-active" type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-[#B01D7A] focus:ring-[#B01D7A] dark:border-purple-500/40 dark:bg-white/10">
                    <span>Tampilkan aktif di halaman utama</span>
                </label>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" data-close-admin-modal="edit-product-modal"
                            class="rounded-full border border-slate-200 px-5 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50 dark:border-purple-500/30 dark:text-purple-200 dark:hover:bg-white/5">
                        Batal
                    </button>
                    <button type="submit"
                            class="rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875] px-6 py-2.5 text-xs font-extrabold text-white shadow-md hover:brightness-110">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const openAdminModal = (id) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');
        el.classList.add('flex');
    };

    const closeAdminModal = (id) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('hidden');
        el.classList.remove('flex');
    };

    document.querySelectorAll('[data-close-admin-modal]').forEach((btn) => {
        btn.addEventListener('click', () => closeAdminModal(btn.dataset.closeAdminModal));
    });

    ['edit-candidate-modal', 'edit-product-modal'].forEach((id) => {
        const modal = document.getElementById(id);
        modal?.addEventListener('click', (e) => {
            if (e.target === modal) closeAdminModal(id);
        });
    });

    document.querySelectorAll('[data-open-edit-candidate]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const form = document.getElementById('edit-candidate-form');
            if (form) form.action = btn.dataset.updateUrl || '';
            document.getElementById('edit-cand-number').value = btn.dataset.number || '';
            document.getElementById('edit-cand-name').value = btn.dataset.name || '';
            document.getElementById('edit-cand-tagline').value = btn.dataset.tagline || '';
            document.getElementById('edit-cand-bio').value = btn.dataset.bio || '';
            document.getElementById('edit-cand-photo').value = btn.dataset.photo || '';
            openAdminModal('edit-candidate-modal');
        });
    });

    document.querySelectorAll('[data-open-edit-product]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const form = document.getElementById('edit-product-form');
            if (form) form.action = btn.dataset.updateUrl || '';
            document.getElementById('edit-prod-name').value = btn.dataset.name || '';
            document.getElementById('edit-prod-type').value = btn.dataset.type || 'merch_product';
            document.getElementById('edit-prod-price').value = btn.dataset.price || '';
            document.getElementById('edit-prod-yield').value = btn.dataset.yield || '';
            document.getElementById('edit-prod-image').value = btn.dataset.image || '';
            document.getElementById('edit-prod-desc').value = btn.dataset.description || '';
            document.getElementById('edit-prod-active').checked = btn.dataset.active === '1';
            openAdminModal('edit-product-modal');
        });
    });
});
</script>
@endpush
