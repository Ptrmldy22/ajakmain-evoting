@extends('layouts.app')

@section('title', ($event?->title ?? 'AjakMain Vote') . ' — AjakMain x Inlife Surabaya E-Voting')

@section('content')
    @php
        $userBalance = auth()->check() ? (int) auth()->user()->vote_balance : 0;
        $isVotingOpen = $event ? $event->isVotingOpen() : false;
        $periodText = $event ? $event->formattedPeriod() : null;
    @endphp

    @if (! $event)
        <section class="mx-auto max-w-2xl py-16 text-center">
            <div class="rounded-[28px] border border-white bg-white/90 p-10 shadow-sm dark:border-purple-500/20 dark:bg-[#1A1229]">
                <img src="{{ asset('images/mascot-ajakmain.png') }}" alt="Maskot AjakMain" class="mx-auto h-32 w-32 object-contain animate-mascot">
                <h1 class="mt-4 text-2xl font-extrabold text-slate-900 dark:text-white">Belum Ada Event Voting Aktif</h1>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Silakan jalankan seeder database atau tambahkan event baru.</p>
                <a href="{{ route('admin.sales') }}" class="mt-6 inline-flex items-center rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875] px-6 py-3 text-sm font-bold text-white shadow-md">
                    Buka Demo Sales Dashboard
                </a>
            </div>
        </section>
    @else
        <div class="space-y-10 sm:space-y-12 pt-8 sm:pt-12">
            {{-- 1. AjakMain Deep Purple -> Magenta Hero Banner --}}
            <section class="relative overflow-visible rounded-[26px] sm:rounded-[30px] bg-gradient-to-r from-[#2D1458] via-[#6A1B7A] to-[#B01D7A] px-5 py-6 text-white shadow-[0_20px_48px_-14px_rgba(106,27,122,0.55)] sm:px-9 sm:py-7">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden rounded-[26px] sm:rounded-[30px]">
                    <div class="absolute -left-10 -top-10 h-44 w-44 rounded-full bg-purple-400/15 blur-2xl"></div>
                    <div class="absolute bottom-0 right-1/3 h-36 w-36 rounded-full bg-pink-400/20 blur-2xl"></div>
                </div>

                <div class="relative flex flex-col-reverse items-center md:block">
                    <div class="text-center md:pr-56 md:text-left lg:pr-64">
                        <div class="flex flex-wrap items-center justify-center gap-2 md:justify-start">
                            @if ($isVotingOpen)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-400/20 px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-wider text-emerald-100 ring-1 ring-emerald-300/35 backdrop-blur-sm">
                                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-300"></span>
                                    Sedang Berlangsung
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-500/35 px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-wider text-white ring-1 ring-rose-200/40 backdrop-blur-sm">
                                    <span class="h-2 w-2 rounded-full bg-rose-200"></span>
                                    Voting Ditutup
                                </span>
                            @endif

                            @if ($periodText)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3.5 py-1 text-[11px] font-extrabold text-white ring-1 ring-white/20 backdrop-blur-sm">
                                    <svg class="h-3.5 w-3.5 text-amber-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                    </svg>
                                    <span>Periode Voting: {{ $periodText }}</span>
                                </span>
                            @endif
                        </div>

                        <h1 class="mt-3 text-xl font-extrabold leading-tight tracking-tight text-white sm:text-2xl lg:text-3xl">
                            {{ $event->title }}
                        </h1>

                        @if ($event->description)
                            <p class="mt-1.5 line-clamp-2 max-w-2xl text-xs leading-relaxed text-purple-100/90 sm:text-sm mx-auto md:mx-0">
                                {{ $event->description }}
                            </p>
                        @endif

                        <div class="mt-4 flex flex-wrap items-center justify-center gap-2.5 md:justify-start">
                            <a href="#leaderboard"
                               class="inline-flex items-center gap-1.5 rounded-full bg-white px-5 py-2.5 text-xs font-extrabold text-[#4B146B] shadow-lg transition hover:scale-[1.02] hover:bg-pink-50 sm:text-sm">
                                <span>Dukung Kandidat</span>
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                            <a href="#store-section"
                               class="inline-flex items-center rounded-full bg-white/15 px-4 py-2.5 text-xs font-bold text-white ring-1 ring-white/25 backdrop-blur-sm transition hover:bg-white/25">
                                Isi Saldo Suara
                            </a>

                            <div class="flex flex-wrap items-center justify-center gap-2 md:ml-1">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1.5 text-xs font-extrabold text-white ring-1 ring-white/20">
                                    <span class="text-amber-300">{{ number_format($totalVotesCast, 0, ',', '.') }}</span> Total Suara
                                </span>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1.5 text-xs font-bold text-white ring-1 ring-white/20">
                                    <span>{{ $candidates->count() }}</span> Kandidat
                                </span>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1.5 text-xs font-bold text-white ring-1 ring-white/20">
                                    <span>{{ $ballotPackages->count() + $merchProducts->count() }}</span> Paket &amp; Merch
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="pointer-events-none relative z-20 -mt-14 mb-2 flex justify-center md:absolute md:right-4 md:-bottom-7 md:mt-0 md:mb-0 lg:right-8 lg:-bottom-8">
                        <img src="{{ asset('images/mascot-ajakmain.png') }}"
                             alt="Maskot AjakMain Vote"
                             class="animate-mascot h-40 w-40 object-contain drop-shadow-[0_20px_28px_rgba(45,20,88,0.5)] sm:h-48 sm:w-48 md:h-56 md:w-56 lg:h-64 lg:w-64">
                    </div>
                </div>
            </section>

            {{-- 2. Full-Image Stacked Swipe Deck with Podium Crowns --}}
            <section id="leaderboard" class="overflow-x-clip py-1">
                <div class="flex flex-col items-center text-center">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-purple-100 px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-wider text-[#6A1B7A] dark:bg-purple-950/70 dark:text-pink-300 dark:ring-1 dark:ring-purple-500/30">
                        Live Leaderboard &bull; Swipe &amp; Tap Card
                    </span>
                    <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-3xl">
                        Peringkat &amp; Nominasi Kandidat
                    </h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 sm:text-sm">
                        Swipe ke samping untuk pindah kandidat, atau <span class="font-bold text-[#A8207A] dark:text-pink-400">pencet kartu untuk membalik &amp; lihat detail</span>
                    </p>
                </div>

                <div class="relative mx-auto mt-6 max-w-5xl">
                    <button type="button"
                            id="deck-prev"
                            aria-label="Kandidat sebelumnya"
                            class="hidden sm:flex absolute left-2 top-1/2 z-40 h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/95 text-slate-700 shadow-lg ring-1 ring-slate-200/80 backdrop-blur-sm transition hover:scale-105 hover:bg-gradient-to-r hover:from-[#6D1B7B] hover:to-[#C21875] hover:text-white dark:bg-[#1E1533] dark:text-slate-200 dark:ring-purple-500/30">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                    </button>

                    <button type="button"
                            id="deck-next"
                            aria-label="Kandidat berikutnya"
                            class="hidden sm:flex absolute right-2 top-1/2 z-40 h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/95 text-slate-700 shadow-lg ring-1 ring-slate-200/80 backdrop-blur-sm transition hover:scale-105 hover:bg-gradient-to-r hover:from-[#6D1B7B] hover:to-[#C21875] hover:text-white dark:bg-[#1E1533] dark:text-slate-200 dark:ring-purple-500/30">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>

                    <div id="candidate-deck"
                         class="relative mx-auto mt-6 h-[425px] sm:h-[485px] w-full select-none touch-pan-y cursor-grab active:cursor-grabbing">
                        @foreach ($candidates as $index => $candidate)
                            @php
                                $rank = $index + 1;
                                $barWidth = $totalVotesCast > 0
                                    ? min(100, max(round(($candidate->total_votes / $totalVotesCast) * 100, 1), $candidate->total_votes > 0 ? 8 : 0))
                                    : 0;

                                $podiumCardClass = match ($rank) {
                                    1 => 'ring-2 ring-amber-400 shadow-xl shadow-amber-500/20 bg-gradient-to-b from-amber-50/90 via-white to-white dark:from-amber-950/60 dark:via-[#1C1430] dark:to-[#1C1430]',
                                    2 => 'ring-2 ring-slate-300 shadow-lg shadow-slate-400/20 bg-gradient-to-b from-slate-100/80 via-white to-white dark:from-slate-800/80 dark:via-[#1C1430] dark:to-[#1C1430]',
                                    3 => 'ring-2 ring-orange-400/80 shadow-lg shadow-orange-500/15 bg-gradient-to-b from-orange-50/80 via-white to-white dark:from-orange-950/50 dark:via-[#1C1430] dark:to-[#1C1430]',
                                    default => 'border-2 border-white/95 bg-white shadow-[0_22px_50px_-12px_rgba(106,27,122,0.3)] dark:border-purple-500/30 dark:bg-[#1C1430]',
                                };

                                $rankBadgeClass = match ($rank) {
                                    1 => 'bg-gradient-to-r from-amber-300 via-amber-400 to-yellow-500 text-amber-950 ring-2 ring-white',
                                    2 => 'bg-gradient-to-r from-slate-100 via-slate-200 to-slate-300 text-slate-800 ring-2 ring-white',
                                    3 => 'bg-gradient-to-r from-orange-300 via-amber-500 to-orange-600 text-white ring-2 ring-white',
                                    default => 'bg-[#2D1458]/90 text-white ring-1 ring-white/40',
                                };

                                $rankLabel = "Peringkat #{$rank}";
                            @endphp

                            <article data-deck-card
                                     data-searchable-item
                                     data-deck-index="{{ $index }}"
                                     data-search-text="{{ mb_strtolower($candidate->name . ' ' . $candidate->tagline . ' ' . $candidate->bio . ' ' . $candidate->candidate_number) }}"
                                     style="transition: transform 0.42s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.35s ease, filter 0.35s ease;"
                                     class="deck-card-perspective overflow-visible absolute left-1/2 top-9 h-[360px] w-[236px] sm:h-[420px] sm:w-[300px]">
                                <div class="deck-card-inner cursor-pointer">
                                    {{-- FRONT FACE --}}
                                    <div class="deck-card-face overflow-visible rounded-[26px] p-1.5 {{ $podiumCardClass }}">
                                        @if ($rank === 1)
                                            <div class="pointer-events-none absolute -top-6 left-1/2 z-30 -translate-x-1/2">
                                                <svg class="h-12 w-12 animate-crown-float drop-shadow-[0_6px_14px_rgba(245,158,11,0.65)]" viewBox="0 0 64 52" fill="none" aria-hidden="true">
                                                    <defs>
                                                        <linearGradient id="crownGoldGrad-{{ $candidate->id }}" x1="8" y1="6" x2="56" y2="46" gradientUnits="userSpaceOnUse">
                                                            <stop offset="0%" stop-color="#FDE047"/>
                                                            <stop offset="52%" stop-color="#F59E0B"/>
                                                            <stop offset="100%" stop-color="#B45309"/>
                                                        </linearGradient>
                                                    </defs>
                                                    <path d="M10 38L5 14L20 25L32 7L44 25L59 14L54 38H10Z"
                                                          fill="url(#crownGoldGrad-{{ $candidate->id }})"
                                                          stroke="#78350F"
                                                          stroke-width="2"
                                                          stroke-linejoin="round"/>
                                                    <rect x="10" y="39" width="44" height="7" rx="3.5"
                                                          fill="url(#crownGoldGrad-{{ $candidate->id }})"
                                                          stroke="#78350F"
                                                          stroke-width="1.8"/>
                                                    <circle cx="32" cy="6.5" r="3.5" fill="#FEF08A" stroke="#92400E" stroke-width="1.5"/>
                                                    <circle cx="5" cy="13" r="3" fill="#FEF08A" stroke="#92400E" stroke-width="1.4"/>
                                                    <circle cx="59" cy="13" r="3" fill="#FEF08A" stroke="#92400E" stroke-width="1.4"/>
                                                    <circle cx="20" cy="24" r="2.2" fill="#EC4899" stroke="#FFF" stroke-width="1"/>
                                                    <circle cx="32" cy="27" r="2.8" fill="#EF4444" stroke="#FFF" stroke-width="1.2"/>
                                                    <circle cx="44" cy="24" r="2.2" fill="#38BDF8" stroke="#FFF" stroke-width="1"/>
                                                </svg>
                                            </div>
                                        @elseif ($rank === 2)
                                            <div class="pointer-events-none absolute -top-6 left-1/2 z-30 -translate-x-1/2">
                                                <svg class="h-10 w-10 drop-shadow-[0_4px_12px_rgba(148,163,184,0.6)]" viewBox="0 0 64 52" fill="none" aria-hidden="true">
                                                    <defs>
                                                        <linearGradient id="crownSilverGrad-{{ $candidate->id }}" x1="8" y1="6" x2="56" y2="46" gradientUnits="userSpaceOnUse">
                                                            <stop offset="0%" stop-color="#F8FAFC"/>
                                                            <stop offset="52%" stop-color="#CBD5E1"/>
                                                            <stop offset="100%" stop-color="#64748B"/>
                                                        </linearGradient>
                                                    </defs>
                                                    <path d="M10 38L5 14L20 25L32 7L44 25L59 14L54 38H10Z"
                                                          fill="url(#crownSilverGrad-{{ $candidate->id }})"
                                                          stroke="#475569"
                                                          stroke-width="2"
                                                          stroke-linejoin="round"/>
                                                    <rect x="10" y="39" width="44" height="7" rx="3.5"
                                                          fill="url(#crownSilverGrad-{{ $candidate->id }})"
                                                          stroke="#475569"
                                                          stroke-width="1.8"/>
                                                    <circle cx="32" cy="6.5" r="3.4" fill="#FFFFFF" stroke="#475569" stroke-width="1.5"/>
                                                    <circle cx="5" cy="13" r="2.8" fill="#FFFFFF" stroke="#475569" stroke-width="1.4"/>
                                                    <circle cx="59" cy="13" r="2.8" fill="#FFFFFF" stroke="#475569" stroke-width="1.4"/>
                                                    <circle cx="32" cy="27" r="2.6" fill="#38BDF8" stroke="#FFF" stroke-width="1.1"/>
                                                </svg>
                                            </div>
                                        @elseif ($rank === 3)
                                            <div class="pointer-events-none absolute -top-6 left-1/2 z-30 -translate-x-1/2">
                                                <svg class="h-10 w-10 drop-shadow-[0_4px_12px_rgba(217,119,6,0.55)]" viewBox="0 0 64 52" fill="none" aria-hidden="true">
                                                    <defs>
                                                        <linearGradient id="crownBronzeGrad-{{ $candidate->id }}" x1="8" y1="6" x2="56" y2="46" gradientUnits="userSpaceOnUse">
                                                            <stop offset="0%" stop-color="#FDBA74"/>
                                                            <stop offset="52%" stop-color="#D97706"/>
                                                            <stop offset="100%" stop-color="#7C2D12"/>
                                                        </linearGradient>
                                                    </defs>
                                                    <path d="M10 38L5 14L20 25L32 7L44 25L59 14L54 38H10Z"
                                                          fill="url(#crownBronzeGrad-{{ $candidate->id }})"
                                                          stroke="#7C2D12"
                                                          stroke-width="2"
                                                          stroke-linejoin="round"/>
                                                    <rect x="10" y="39" width="44" height="7" rx="3.5"
                                                          fill="url(#crownBronzeGrad-{{ $candidate->id }})"
                                                          stroke="#7C2D12"
                                                          stroke-width="1.8"/>
                                                    <circle cx="32" cy="6.5" r="3.4" fill="#FED7AA" stroke="#7C2D12" stroke-width="1.5"/>
                                                    <circle cx="5" cy="13" r="2.8" fill="#FED7AA" stroke="#7C2D12" stroke-width="1.4"/>
                                                    <circle cx="59" cy="13" r="2.8" fill="#FED7AA" stroke="#7C2D12" stroke-width="1.4"/>
                                                    <circle cx="32" cy="27" r="2.6" fill="#F59E0B" stroke="#FFF" stroke-width="1.1"/>
                                                </svg>
                                            </div>
                                        @endif

                                        <div class="relative h-full w-full overflow-hidden rounded-[20px] bg-slate-900">
                                            <img src="{{ $candidate->photo_url }}"
                                                 alt="{{ $candidate->name }}"
                                                 draggable="false"
                                                 loading="lazy"
                                                 class="absolute inset-0 h-full w-full object-cover object-center">

                                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/45 to-transparent"></div>

                                            <div class="relative z-10 flex items-center justify-between gap-2 p-3.5">
                                                <span class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider shadow-md {{ $rankBadgeClass }}">
                                                    <span>{{ $rankLabel }}</span>
                                                </span>
                                            </div>

                                            <div class="absolute inset-x-0 bottom-0 z-10 p-4 text-white">
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-white/15 px-2.5 py-0.5 font-mono text-[11px] font-extrabold tracking-wider text-pink-200 ring-1 ring-white/25 backdrop-blur-md">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-pink-300"></span>
                                                        NO. PESERTA {{ $candidate->candidate_number }}
                                                    </span>
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-white/80">
                                                        Tap detail ↻
                                                    </span>
                                                </div>

                                                <h3 class="mt-2 line-clamp-2 text-base font-extrabold leading-snug text-white sm:text-lg">
                                                    {{ $candidate->name }}
                                                </h3>

                                                <div class="mt-2">
                                                    <div class="flex items-baseline justify-between gap-2 text-xs">
                                                        <span class="font-bold text-white/75">Total Vote</span>
                                                        <span class="font-extrabold text-amber-200">
                                                            {{ number_format($candidate->total_votes, 0, ',', '.') }} suara
                                                        </span>
                                                    </div>
                                                    <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-white/25">
                                                        <div class="h-full rounded-full bg-gradient-to-r from-[#8E24AA] to-[#EC4899] transition-all duration-500"
                                                             style="width: {{ $barWidth }}%"></div>
                                                    </div>
                                                </div>

                                                <button type="button"
                                                        data-open-vote-modal
                                                        data-candidate-id="{{ $candidate->id }}"
                                                        data-candidate-name="{{ $candidate->name }}"
                                                        @disabled(! $isVotingOpen)
                                                        class="mt-3.5 inline-flex w-full items-center justify-center gap-1.5 rounded-full px-4 py-2.5 text-xs font-extrabold transition {{ $isVotingOpen ? 'bg-gradient-to-r from-[#6D1B7B] to-[#C21875] text-white shadow-lg shadow-pink-950/40 hover:brightness-110 active:scale-[0.98]' : 'cursor-not-allowed bg-slate-500/70 text-slate-200' }}">
                                                    <span>{{ $isVotingOpen ? 'Voting' : 'Voting Ditutup' }}</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- BACK FACE (Detail Kandidat) --}}
                                    <div class="deck-card-face deck-card-back flex flex-col justify-between overflow-hidden rounded-[26px] border-2 border-white bg-gradient-to-b from-white via-white to-purple-50/90 p-4 text-slate-900 shadow-[0_22px_50px_-12px_rgba(106,27,122,0.34)] dark:border-purple-500/30 dark:from-[#1D1430] dark:via-[#181128] dark:to-[#130C20] dark:text-slate-100 sm:p-5">
                                        <div class="flex min-h-0 flex-1 flex-col">
                                            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3 dark:border-purple-500/20">
                                                <div class="flex items-center gap-1.5">
                                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase {{ $rankBadgeClass }}">
                                                        {{ $rankLabel }}
                                                    </span>
                                                    <span class="inline-flex items-center rounded-lg bg-[#2D1458] px-2 py-0.5 font-mono text-[10px] font-extrabold text-white">
                                                        NO. {{ $candidate->candidate_number }}
                                                    </span>
                                                </div>
                                                <button type="button"
                                                        class="inline-flex items-center gap-1 rounded-full bg-purple-100 px-2.5 py-1 text-[11px] font-extrabold text-[#6A1B7A] transition hover:bg-purple-200 dark:bg-purple-950/80 dark:text-pink-300">
                                                    ↻ Balik
                                                </button>
                                            </div>

                                            <div class="mt-3 flex items-center gap-3">
                                                <img src="{{ $candidate->photo_url }}" alt="{{ $candidate->name }}" class="h-12 w-12 shrink-0 rounded-2xl object-cover ring-2 ring-purple-200 dark:ring-purple-500/40">
                                                <div class="min-w-0">
                                                    <h3 class="line-clamp-2 text-sm font-extrabold leading-snug text-slate-900 dark:text-white">
                                                        {{ $candidate->name }}
                                                    </h3>
                                                    <p class="mt-0.5 line-clamp-1 text-[11px] font-bold text-[#A8207A] dark:text-pink-400">
                                                        {{ $candidate->tagline ?: 'Kandidat Resmi AjakMain' }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="mt-3 flex-1 overflow-y-auto rounded-2xl bg-slate-50 p-3 ring-1 ring-slate-100 dark:bg-white/5 dark:ring-white/10">
                                                <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Detail &amp; Profil Kandidat</p>
                                                <p class="mt-1.5 text-xs leading-relaxed text-slate-700 dark:text-slate-300">
                                                    {{ $candidate->bio ?: 'Kandidat aktif dalam komunitas kreatif dan olahraga Surabaya bersama AjakMain x Inlife Surabaya.' }}
                                                </p>
                                            </div>

                                            <div class="mt-3 rounded-2xl bg-purple-50/90 p-2.5 ring-1 ring-purple-100 dark:bg-purple-950/50 dark:ring-purple-500/20">
                                                <div class="flex items-baseline justify-between gap-2 text-xs">
                                                    <span class="font-extrabold text-[#6A1B7A] dark:text-pink-300">Total Suara</span>
                                                    <span class="font-extrabold text-slate-900 dark:text-white">
                                                        {{ number_format($candidate->total_votes, 0, ',', '.') }} suara
                                                    </span>
                                                </div>
                                                <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-purple-200 dark:bg-purple-900/60">
                                                    <div class="h-full rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875]"
                                                         style="width: {{ $barWidth }}%"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <button type="button"
                                                data-open-vote-modal
                                                data-candidate-id="{{ $candidate->id }}"
                                                data-candidate-name="{{ $candidate->name }}"
                                                @disabled(! $isVotingOpen)
                                                class="mt-3 inline-flex w-full shrink-0 items-center justify-center gap-1.5 rounded-full px-4 py-2.5 text-xs font-extrabold transition {{ $isVotingOpen ? 'bg-gradient-to-r from-[#6D1B7B] to-[#C21875] text-white shadow-md hover:brightness-110' : 'cursor-not-allowed bg-slate-300 text-slate-500 dark:bg-slate-700 dark:text-slate-400' }}">
                                            <span>{{ $isVotingOpen ? 'Voting' : 'Voting Ditutup' }}</span>
                                        </button>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div id="deck-empty-state" class="hidden py-12 text-center">
                        <p class="text-sm font-bold text-slate-500 dark:text-slate-400">Kandidat yang dicari tidak ditemukan.</p>
                    </div>

                    <div class="mt-2 flex items-center justify-center gap-3">
                        <button type="button"
                                id="deck-prev-mobile"
                                aria-label="Kandidat sebelumnya"
                                class="flex sm:hidden h-8 w-8 items-center justify-center rounded-full bg-white text-slate-700 shadow ring-1 ring-slate-200/80 dark:bg-[#1E1533] dark:text-slate-200 dark:ring-purple-500/30">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                            </svg>
                        </button>

                        <div id="deck-dots" class="flex items-center justify-center gap-2">
                            @foreach ($candidates as $index => $candidate)
                                <button type="button"
                                        data-deck-dot="{{ $index }}"
                                        aria-label="Pilih kandidat {{ $index + 1 }}"
                                        class="h-2.5 rounded-full transition-all duration-300 {{ $index === 0 ? 'w-7 bg-[#A8207A]' : 'w-2.5 bg-purple-200 hover:bg-purple-300 dark:bg-purple-800 dark:hover:bg-purple-700' }}"></button>
                            @endforeach
                        </div>

                        <button type="button"
                                id="deck-next-mobile"
                                aria-label="Kandidat berikutnya"
                                class="flex sm:hidden h-8 w-8 items-center justify-center rounded-full bg-white text-slate-700 shadow ring-1 ring-slate-200/80 dark:bg-[#1E1533] dark:text-slate-200 dark:ring-purple-500/30">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </div>
                </div>
            </section>

            {{-- 3. Unified Top-Up Saldo Store --}}
            <section id="store-section" class="space-y-6 rounded-[24px] sm:rounded-[28px] border border-white/80 bg-white/90 p-4 shadow-[0_12px_30px_-8px_rgba(106,27,122,0.12)] backdrop-blur-md transition-colors dark:border-purple-500/20 dark:bg-[#1A1229]/90 sm:p-7">
                <div class="flex flex-col justify-between gap-2 border-b border-slate-100 pb-4 dark:border-purple-500/20 sm:flex-row sm:items-end">
                    <div>
                        <span class="inline-flex items-center rounded-full bg-purple-100 px-3 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-[#6A1B7A] dark:bg-purple-950/80 dark:text-pink-300">
                            Top-Up Saldo Suara
                        </span>
                        <h2 class="mt-1.5 text-xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-2xl">
                            Paket Ballot &amp; Merchandise Berhadiah Saldo Suara
                        </h2>
                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400 sm:text-sm">
                            Beli Paket Ballot atau Merchandise/Tiket AjakMain — setelah lunas, Saldo Suara langsung bertambah ke akun kamu dan bisa dipakai memilih kandidat mana saja.
                        </p>
                    </div>
                </div>

                {{-- Channel 1: Ballot Packages --}}
                <div>
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#6A1B7A] dark:text-pink-300">Paket Ballot Instan</h3>
                    <div class="mt-3 grid gap-4 sm:grid-cols-3">
                        @foreach ($ballotPackages as $pkg)
                            <article data-searchable-item
                                     data-search-text="{{ mb_strtolower($pkg->name . ' ' . $pkg->description) }}"
                                     class="flex flex-col justify-between rounded-[22px] border border-purple-100 bg-gradient-to-br from-purple-50/70 to-white p-4 shadow-sm transition hover:border-pink-300 hover:shadow-md dark:border-purple-500/25 dark:from-[#231738] dark:to-[#1B132B]">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875] px-3 py-1 text-xs font-extrabold text-white">
                                            +{{ number_format($pkg->ballot_yield, 0, ',', '.') }} Suara
                                        </span>
                                        <span class="text-[11px] font-bold text-slate-400">Paket Ballot</span>
                                    </div>
                                    <h4 class="mt-3 text-base font-extrabold text-slate-900 dark:text-white">{{ $pkg->name }}</h4>
                                    @if ($pkg->description)
                                        <p class="mt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-300">{{ $pkg->description }}</p>
                                    @endif
                                </div>

                                <div class="mt-4 flex items-center justify-between gap-2 border-t border-purple-100/80 pt-3 dark:border-purple-500/20">
                                    <p class="text-lg font-extrabold text-slate-900 dark:text-white">
                                        Rp{{ number_format($pkg->price, 0, ',', '.') }}
                                    </p>
                                    <button type="button"
                                            data-open-topup-modal
                                            data-product-id="{{ $pkg->id }}"
                                            data-product-name="{{ $pkg->name }}"
                                            data-product-price="{{ $pkg->price }}"
                                            data-product-yield="{{ $pkg->ballot_yield }}"
                                            class="rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875] px-4 py-2 text-xs font-extrabold text-white shadow-sm transition hover:scale-[1.02]">
                                        Beli Paket
                                    </button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                {{-- Channel 2: Partner Packages & Event Tickets --}}
                <div class="pt-2">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#A8207A] dark:text-emerald-300">Paket Partner Telkomsel, by.U &amp; Tiket Event</h3>
                    <div class="mt-3 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @forelse ($merchProducts as $merchIdx => $product)
                            @php
                                $merchBg = match ($merchIdx % 3) {
                                    0 => 'from-sky-100 to-cyan-100 dark:from-sky-950/60 dark:to-cyan-950/60',
                                    1 => 'from-rose-100 to-red-100 dark:from-rose-950/60 dark:to-red-950/60',
                                    default => 'from-purple-100 to-fuchsia-100 dark:from-purple-950/60 dark:to-fuchsia-950/60',
                                };
                            @endphp
                            <article data-searchable-item
                                     data-search-text="{{ mb_strtolower($product->name . ' ' . $product->description) }}"
                                     class="flex flex-col justify-between overflow-hidden rounded-[22px] border border-slate-100 bg-slate-50/70 p-2.5 transition hover:border-pink-300 hover:bg-white hover:shadow-lg dark:border-purple-500/20 dark:bg-[#221836] dark:hover:bg-[#271C3D]">
                                <div>
                                    <div class="relative aspect-[3/4] w-full overflow-hidden rounded-[16px] bg-gradient-to-br {{ $merchBg }}">
                                        @if ($product->image_url)
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover object-center">
                                        @endif
                                    </div>
                                    <div class="px-2 pt-3.5">
                                        <span class="mb-2 inline-flex items-center rounded-full bg-emerald-500/15 px-3 py-1 text-[11px] font-extrabold text-emerald-700 ring-1 ring-emerald-500/25 dark:bg-emerald-500/20 dark:text-emerald-300">
                                            +{{ number_format($product->ballot_yield, 0, ',', '.') }} Saldo Suara
                                        </span>
                                        <h4 class="text-base font-extrabold text-slate-900 dark:text-white">{{ $product->name }}</h4>
                                        @if ($product->description)
                                            <p class="mt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-300">{{ $product->description }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-2 pt-3.5 pb-1 dark:border-purple-500/20">
                                    <div>
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Harga</p>
                                        <p class="text-lg font-extrabold text-slate-900 dark:text-white">
                                            Rp{{ number_format($product->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <button type="button"
                                            data-open-topup-modal
                                            data-product-id="{{ $product->id }}"
                                            data-product-name="{{ $product->name }}"
                                            data-product-price="{{ $product->price }}"
                                            data-product-yield="{{ $product->ballot_yield }}"
                                            class="rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875] px-4 py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:scale-[1.02]">
                                        Beli Produk &amp; Isi Saldo
                                    </button>
                                </div>
                            </article>
                        @empty
                            <p class="col-span-3 text-sm text-slate-500 dark:text-slate-400">Belum ada produk merchandise aktif.</p>
                        @endforelse
                    </div>
                </div>
            </section>

            {{-- 4. Recent Supporters Live Feed --}}
            <section id="supporters-feed" class="overflow-hidden rounded-[24px] sm:rounded-[28px] border border-white/80 bg-white/95 p-4 shadow-[0_12px_30px_-8px_rgba(106,27,122,0.12)] transition-colors dark:border-purple-500/20 dark:bg-[#1A1229]/95 sm:p-7">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4 dark:border-purple-500/20">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white sm:text-xl">Dukungan Terbaru (Recent Supporters)</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">8 suara terbaru yang dikirim pemilih dari Saldo Suara mereka</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-extrabold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                        <span class="h-1.5 w-1.5 animate-ping rounded-full bg-emerald-500"></span>
                        Live Update
                    </span>
                </div>

                <div class="mt-3 grid grid-cols-1 gap-x-6 divide-y divide-slate-100 dark:divide-purple-500/15 md:grid-cols-2 md:divide-y-0">
                    @forelse ($recentSupporters as $supIdx => $log)
                        @php
                            $avatarColors = [
                                'bg-purple-100 text-[#6A1B7A] dark:bg-purple-900/60 dark:text-purple-200',
                                'bg-pink-100 text-[#B01D7A] dark:bg-pink-900/60 dark:text-pink-200',
                                'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200',
                                'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-200',
                            ];
                            $avatarClass = $avatarColors[$supIdx % 4];
                        @endphp
                        <div class="flex min-w-0 items-center justify-between gap-2.5 py-3 md:border-b md:border-slate-100 dark:md:border-purple-500/15">
                            <div class="flex min-w-0 flex-1 items-center gap-2.5 sm:gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-extrabold sm:h-10 sm:w-10 {{ $avatarClass }}">
                                    {{ mb_strtoupper(mb_substr($log->user?->name ?? 'V', 0, 2)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-xs font-bold text-slate-900 dark:text-white sm:text-sm">
                                        {{ $log->user?->maskedName() ?? 'Voter' }}
                                        <span class="font-medium text-slate-500 dark:text-slate-400">mendukung</span>
                                        <span class="text-[#A8207A] dark:text-pink-400">{{ $log->candidate?->name ?? 'Kandidat' }}</span>
                                    </p>
                                    <p class="mt-0.5 text-[11px] text-slate-400 sm:text-xs">
                                        {{ $log->created_at?->locale('id')->diffForHumans() ?? 'Baru saja' }}
                                    </p>
                                </div>
                            </div>
                            <span class="shrink-0 whitespace-nowrap rounded-full bg-purple-50 px-2.5 py-1 text-[11px] font-extrabold text-[#6A1B7A] dark:bg-purple-950/80 dark:text-pink-300 sm:px-3 sm:text-xs">
                                +{{ number_format($log->votes_cast, 0, ',', '.') }} Suara
                            </span>
                        </div>
                    @empty
                        <p class="col-span-2 py-8 text-center text-sm text-slate-400">Belum ada suara yang masuk. Jadilah pendukung pertama!</p>
                    @endforelse
                </div>
            </section>
        </div>

        {{-- Modal 1: KONFIRMASI VOTING --}}
        <div id="vote-confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/65 p-4 backdrop-blur-sm">
            <div class="relative w-full max-w-md overflow-hidden rounded-[28px] bg-white p-6 shadow-2xl dark:border dark:border-purple-500/30 dark:bg-[#1B132B] sm:p-7">
                <div class="flex items-center justify-between gap-3">
                    <span class="inline-flex items-center rounded-full bg-pink-100 px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-wider text-pink-600 dark:bg-pink-950/70 dark:text-pink-300">
                        KONFIRMASI VOTING
                    </span>
                    <button type="button"
                            data-close-modal="vote-confirm-modal"
                            aria-label="Tutup modal"
                            class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-slate-200 hover:text-slate-800 dark:bg-white/10 dark:text-slate-300 dark:hover:bg-white/20">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <h3 class="mt-4 text-xl font-extrabold leading-snug text-slate-900 dark:text-white sm:text-2xl">
                    Beri suara untuk <span id="vote-modal-candidate-name" class="text-pink-600 dark:text-pink-400"></span>
                </h3>
                <p class="mt-1.5 text-sm text-slate-500 dark:text-slate-400">
                    Saldo kamu: <strong class="text-slate-900 dark:text-white">{{ number_format($userBalance, 0, ',', '.') }}</strong> suara. Suara yang sudah dikirim tidak bisa ditarik.
                </p>

                @if ($userBalance > 0)
                    <form action="{{ route('vote.cast') }}" method="POST" class="mt-5">
                        @csrf
                        <input type="hidden" name="candidate_id" id="vote-modal-candidate-id" required>

                        <label for="vote-amount-input" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            JUMLAH SUARA
                        </label>

                        <div class="mt-2 flex items-center overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/60 focus-within:border-[#A8207A] focus-within:ring-2 focus-within:ring-pink-200 dark:border-purple-500/30 dark:bg-white/5">
                            <button type="button"
                                    id="vote-stepper-minus"
                                    aria-label="Kurangi suara"
                                    class="flex h-12 w-14 shrink-0 items-center justify-center border-r border-slate-200 bg-white text-lg font-extrabold text-slate-700 transition hover:bg-slate-100 dark:border-purple-500/30 dark:bg-[#241938] dark:text-white dark:hover:bg-[#2D2045]">
                                &minus;
                            </button>
                            <input id="vote-amount-input"
                                   name="votes"
                                   type="number"
                                   min="1"
                                   max="{{ $userBalance }}"
                                   value="1"
                                   required
                                   class="h-12 w-full bg-transparent text-center text-base font-extrabold text-slate-900 focus:outline-none dark:text-white">
                            <button type="button"
                                    id="vote-stepper-plus"
                                    aria-label="Tambah suara"
                                    class="flex h-12 w-14 shrink-0 items-center justify-center border-l border-slate-200 bg-white text-lg font-extrabold text-slate-700 transition hover:bg-slate-100 dark:border-purple-500/30 dark:bg-[#241938] dark:text-white dark:hover:bg-[#2D2045]">
                                +
                            </button>
                        </div>

                        <div class="mt-6 flex items-center justify-end gap-3">
                            <button type="button"
                                    data-close-modal="vote-confirm-modal"
                                    class="rounded-full px-4 py-2.5 text-sm font-bold text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-slate-300 dark:hover:bg-white/10">
                                Batal
                            </button>
                            <button type="submit"
                                    class="rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875] px-6 py-2.5 text-sm font-extrabold text-white shadow-lg shadow-pink-500/25 transition hover:brightness-110">
                                Kirim suara
                            </button>
                        </div>
                    </form>
                @else
                    <div class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-900 dark:border-amber-500/30 dark:bg-amber-950/40 dark:text-amber-200">
                        <p class="text-sm font-bold">Saldo Suara kamu saat ini kosong (0 suara).</p>
                        <p class="mt-1 text-xs text-amber-800 dark:text-amber-300">Silakan isi Saldo Suara dengan membeli Paket Ballot atau Produk Merchandise resmi AjakMain.</p>
                        <a href="#store-section"
                           id="go-topup-from-modal"
                           class="mt-3 inline-flex w-full items-center justify-center rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875] px-5 py-2.5 text-xs font-extrabold text-white shadow">
                            Beli Produk / Ballot untuk Isi Saldo
                        </a>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <button type="button"
                                data-close-modal="vote-confirm-modal"
                                class="rounded-full px-4 py-2 text-sm font-bold text-slate-500 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/10">
                            Batal
                        </button>
                    </div>
                @endif
            </div>
        </div>

        {{-- Modal 2: Guest Login Prompt Modal --}}
        <div id="guest-login-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/65 p-4 backdrop-blur-sm">
            <div class="relative w-full max-w-md overflow-hidden rounded-[28px] bg-white p-6 shadow-2xl dark:border dark:border-purple-500/30 dark:bg-[#1B132B] sm:p-7">
                <div class="flex items-center justify-between gap-3">
                    <span class="inline-flex items-center rounded-full bg-purple-100 px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-wider text-[#6A1B7A] dark:bg-purple-950/80 dark:text-pink-300">
                        MASUK UNTUK MELANJUTKAN
                    </span>
                    <button type="button"
                            data-close-modal="guest-login-modal"
                            aria-label="Tutup modal"
                            class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 dark:bg-white/10 dark:text-slate-300">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="mt-4 text-center">
                    <img src="{{ asset('images/mascot-ajakmain.png') }}" alt="Maskot AjakMain" class="mx-auto h-20 w-20 object-contain">
                    <h3 class="mt-2 text-xl font-extrabold text-slate-900 dark:text-white">Butuh Akun untuk Voting &amp; Saldo Suara</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                        Silakan masuk terlebih dahulu atau daftar akun baru untuk menyalurkan suara dan mengisi Saldo Suara kamu.
                    </p>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875] px-4 py-3 text-xs font-extrabold text-white shadow-md transition hover:brightness-110">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-4 py-3 text-xs font-extrabold text-slate-700 hover:bg-slate-50 dark:border-purple-500/30 dark:bg-white/5 dark:text-slate-200 dark:hover:bg-white/10">
                        Daftar Akun
                    </a>
                </div>
            </div>
        </div>

        {{-- Modal 3: Top-Up Checkout Modal --}}
        <div id="topup-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/65 p-4 backdrop-blur-sm">
            <div class="relative max-h-[92vh] w-full max-w-lg overflow-y-auto rounded-[28px] border border-white bg-white shadow-2xl dark:border-purple-500/30 dark:bg-[#1B132B]">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4 dark:border-purple-500/20">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">Checkout Top-Up Saldo Suara</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Saldo Suara otomatis bertambah setelah pembayaran lunas</p>
                    </div>
                    <button type="button" data-close-modal="topup-modal" class="rounded-full p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-white/10">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('checkout.store') }}" method="POST" class="space-y-4 p-6">
                    @csrf
                    <input type="hidden" name="product_id" id="topup-product-id" required>

                    <div class="flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-500/30 dark:bg-emerald-950/40">
                        <div>
                            <p id="topup-product-name" class="text-sm font-extrabold text-slate-900 dark:text-white"></p>
                            <p id="topup-product-unit-price" class="mt-0.5 text-xs font-semibold text-slate-600 dark:text-slate-300"></p>
                        </div>
                        <span id="topup-product-yield-badge" class="shrink-0 rounded-full bg-emerald-500 px-3 py-1.5 text-xs font-extrabold text-white"></span>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-3">
                        <div class="sm:col-span-1">
                            <label for="topup-quantity" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Jumlah</label>
                            <input id="topup-quantity" name="quantity" type="number" min="1" max="100" value="1" required
                                   class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-bold text-slate-900 focus:border-[#A8207A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white">
                        </div>
                        <div class="sm:col-span-2 flex items-center justify-between rounded-2xl bg-slate-100 px-4 py-2.5 dark:bg-white/5">
                            <div>
                                <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">Total Pembayaran</p>
                                <p id="topup-total-preview" class="text-base font-extrabold text-slate-900 dark:text-white">Rp0</p>
                            </div>
                            <span id="topup-votes-preview" class="rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875] px-3 py-1 text-xs font-extrabold text-white">+0 Suara</span>
                        </div>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="topup-buyer-name" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Nama Lengkap</label>
                            <input id="topup-buyer-name" name="buyer_name" type="text" required value="{{ auth()->user()?->name }}"
                                   class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#A8207A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white">
                        </div>
                        <div>
                            <label for="topup-buyer-email" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Email</label>
                            <input id="topup-buyer-email" name="buyer_email" type="email" required value="{{ auth()->user()?->email }}"
                                   class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#A8207A] focus:bg-white focus:outline-none dark:border-purple-500/30 dark:bg-white/5 dark:text-white">
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875] px-5 py-3.5 text-sm font-extrabold text-white shadow-lg transition hover:brightness-110">
                        Buat Invoice &amp; Bayar Sekarang
                    </button>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const isLoggedIn = @json(auth()->check());
    const isVotingOpen = @json($isVotingOpen);
    const userBalance = @json($userBalance);
    const formatIDR = (amount) => 'Rp' + new Intl.NumberFormat('id-ID').format(amount);

    const openModal = (id) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');
        el.classList.add('flex');
    };

    const closeModal = (id) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('hidden');
        el.classList.remove('flex');
    };

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(btn.dataset.closeModal));
    });

    ['vote-confirm-modal', 'guest-login-modal', 'topup-modal'].forEach((modalId) => {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal(modalId);
            });
        }
    });

    // =========================================================
    // Full-Image Stacked Coverflow Swipe Deck + 3D Card Flip
    // =========================================================
    const deck = document.getElementById('candidate-deck');
    const allDeckCards = Array.from(document.querySelectorAll('[data-deck-card]'));
    const deckDots = Array.from(document.querySelectorAll('[data-deck-dot]'));
    const deckEmpty = document.getElementById('deck-empty-state');
    let visibleCards = [...allDeckCards];
    let activeDeckIndex = 0;
    let suppressNextClick = false;

    const resetAllFlips = () => {
        allDeckCards.forEach((c) => c.classList.remove('deck-card-flipped'));
    };

    const renderDeck = () => {
        const count = visibleCards.length;
        deck?.classList.toggle('hidden', count === 0);
        deckEmpty?.classList.toggle('hidden', count > 0);

        allDeckCards.forEach((card) => {
            card.style.display = visibleCards.includes(card) ? 'block' : 'none';
        });

        if (count === 0) return;

        activeDeckIndex = ((activeDeckIndex % count) + count) % count;
        const isMobile = window.innerWidth < 640;

        visibleCards.forEach((card, i) => {
            let offset = i - activeDeckIndex;
            if (count >= 4) {
                if (offset > count / 2) offset -= count;
                if (offset < -count / 2) offset += count;
            }

            const absOffset = Math.abs(offset);

            if (absOffset === 0) {
                card.style.zIndex = '30';
                card.style.opacity = '1';
                card.style.filter = 'none';
                card.style.pointerEvents = 'auto';
                card.style.transform = 'translateX(-50%) translateY(0px) scale(1) rotate(0deg)';
            } else if (absOffset === 1) {
                card.classList.remove('deck-card-flipped');
                const shift = offset * (isMobile ? 46 : 72);
                const rot = offset * (isMobile ? 4 : 6);
                card.style.zIndex = '20';
                card.style.opacity = isMobile ? '0.9' : '0.96';
                card.style.filter = 'brightness(0.92)';
                card.style.pointerEvents = 'auto';
                card.style.transform = `translateX(calc(-50% + ${shift}%)) translateY(14px) scale(0.88) rotate(${rot}deg)`;
            } else if (absOffset === 2) {
                card.classList.remove('deck-card-flipped');
                const shift = offset * (isMobile ? 64 : 68);
                const rot = offset * (isMobile ? 7 : 10);
                card.style.zIndex = '10';
                card.style.opacity = isMobile ? '0.7' : '0.85';
                card.style.filter = 'brightness(0.86)';
                card.style.pointerEvents = 'auto';
                card.style.transform = `translateX(calc(-50% + ${shift}%)) translateY(26px) scale(0.76) rotate(${rot}deg)`;
            } else {
                card.classList.remove('deck-card-flipped');
                const shift = (offset >= 0 ? 1 : -1) * 90;
                card.style.zIndex = '1';
                card.style.opacity = '0';
                card.style.pointerEvents = 'none';
                card.style.transform = `translateX(calc(-50% + ${shift}%)) translateY(36px) scale(0.68) rotate(${offset >= 0 ? 12 : -12}deg)`;
            }
        });

        const activeOrigIdx = parseInt(visibleCards[activeDeckIndex]?.dataset.deckIndex || '0', 10);
        deckDots.forEach((dot, idx) => {
            const dotCard = allDeckCards[idx];
            const isDotVisible = dotCard && visibleCards.includes(dotCard);
            dot.style.display = isDotVisible ? '' : 'none';
            const isCurrent = idx === activeOrigIdx;
            dot.classList.toggle('w-7', isCurrent);
            dot.classList.toggle('bg-[#A8207A]', isCurrent);
            dot.classList.toggle('w-2.5', !isCurrent);
            dot.classList.toggle('bg-purple-200', !isCurrent);
            dot.classList.toggle('dark:bg-purple-800', !isCurrent);
        });
    };

    const goDeck = (delta) => {
        if (visibleCards.length === 0) return;
        resetAllFlips();
        activeDeckIndex = (activeDeckIndex + delta + visibleCards.length) % visibleCards.length;
        renderDeck();
    };

    document.getElementById('deck-prev')?.addEventListener('click', () => goDeck(-1));
    document.getElementById('deck-next')?.addEventListener('click', () => goDeck(1));
    document.getElementById('deck-prev-mobile')?.addEventListener('click', () => goDeck(-1));
    document.getElementById('deck-next-mobile')?.addEventListener('click', () => goDeck(1));

    deckDots.forEach((dot) => {
        dot.addEventListener('click', () => {
            const targetOrig = dot.dataset.deckDot;
            const foundIdx = visibleCards.findIndex((c) => c.dataset.deckIndex === targetOrig);
            if (foundIdx !== -1) {
                resetAllFlips();
                activeDeckIndex = foundIdx;
                renderDeck();
            }
        });
    });

    allDeckCards.forEach((card) => {
        card.addEventListener('click', (e) => {
            if (suppressNextClick) {
                suppressNextClick = false;
                return;
            }

            const pos = visibleCards.indexOf(card);
            if (pos === -1) return;

            if (pos !== activeDeckIndex) {
                e.preventDefault();
                e.stopPropagation();
                resetAllFlips();
                activeDeckIndex = pos;
                renderDeck();
                return;
            }

            if (e.target.closest('[data-open-vote-modal]')) {
                return;
            }

            card.classList.toggle('deck-card-flipped');
        });
    });

    let dragStartX = null;
    let dragStartY = null;
    if (deck) {
        deck.addEventListener('pointerdown', (e) => {
            if (e.target.closest('button')) return;
            dragStartX = e.clientX;
            dragStartY = e.clientY;
        });

        deck.addEventListener('pointerup', (e) => {
            if (dragStartX === null) return;
            const dx = e.clientX - dragStartX;
            const dy = e.clientY - dragStartY;
            dragStartX = null;
            dragStartY = null;
            if (Math.abs(dx) > 35 && Math.abs(dx) > Math.abs(dy)) {
                suppressNextClick = true;
                goDeck(dx < 0 ? 1 : -1);
            }
        });

        deck.addEventListener('touchstart', (e) => {
            if (e.target.closest('button')) return;
            dragStartX = e.touches[0].clientX;
            dragStartY = e.touches[0].clientY;
        }, { passive: true });

        deck.addEventListener('touchend', (e) => {
            if (dragStartX === null) return;
            const dx = e.changedTouches[0].clientX - dragStartX;
            const dy = e.changedTouches[0].clientY - dragStartY;
            dragStartX = null;
            dragStartY = null;
            if (Math.abs(dx) > 32 && Math.abs(dx) > Math.abs(dy)) {
                suppressNextClick = true;
                goDeck(dx < 0 ? 1 : -1);
            }
        }, { passive: true });
    }

    window.addEventListener('resize', renderDeck);
    renderDeck();

    // =========================================================
    // Konfirmasi Voting Modal & Stepper (Clamped 1..vote_balance)
    // =========================================================
    const voteInput = document.getElementById('vote-amount-input');
    const clampVoteAmount = (val) => {
        if (userBalance <= 0) return 0;
        const n = parseInt(val, 10);
        if (Number.isNaN(n) || n < 1) return 1;
        if (n > userBalance) return userBalance;
        return n;
    };

    document.getElementById('vote-stepper-minus')?.addEventListener('click', () => {
        if (!voteInput) return;
        voteInput.value = clampVoteAmount(parseInt(voteInput.value || '1', 10) - 1);
    });

    document.getElementById('vote-stepper-plus')?.addEventListener('click', () => {
        if (!voteInput) return;
        voteInput.value = clampVoteAmount(parseInt(voteInput.value || '1', 10) + 1);
    });

    voteInput?.addEventListener('change', () => {
        voteInput.value = clampVoteAmount(voteInput.value);
    });

    document.getElementById('go-topup-from-modal')?.addEventListener('click', () => {
        closeModal('vote-confirm-modal');
    });

    document.querySelectorAll('[data-open-vote-modal]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (!isVotingOpen) return;
            if (!isLoggedIn) {
                openModal('guest-login-modal');
                return;
            }
            document.getElementById('vote-modal-candidate-name').textContent = btn.dataset.candidateName;
            const hiddenId = document.getElementById('vote-modal-candidate-id');
            if (hiddenId) hiddenId.value = btn.dataset.candidateId;
            if (voteInput) voteInput.value = 1;
            openModal('vote-confirm-modal');
        });
    });

    // =========================================================
    // Top-Up Saldo Store Checkout Modal
    // =========================================================
    let activeProductPrice = 0;
    let activeProductYield = 0;
    const topupQty = document.getElementById('topup-quantity');
    const updateTopupSummary = () => {
        const qty = Math.max(1, parseInt(topupQty?.value || '1', 10));
        document.getElementById('topup-total-preview').textContent = formatIDR(activeProductPrice * qty);
        document.getElementById('topup-votes-preview').textContent = `+${(activeProductYield * qty).toLocaleString('id-ID')} Suara`;
    };

    topupQty?.addEventListener('input', updateTopupSummary);

    document.querySelectorAll('[data-open-topup-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!isLoggedIn) {
                openModal('guest-login-modal');
                return;
            }
            activeProductPrice = parseInt(btn.dataset.productPrice || '0', 10);
            activeProductYield = parseInt(btn.dataset.productYield || '0', 10);
            document.getElementById('topup-product-id').value = btn.dataset.productId;
            document.getElementById('topup-product-name').textContent = btn.dataset.productName;
            document.getElementById('topup-product-unit-price').textContent = formatIDR(activeProductPrice) + ' / item';
            document.getElementById('topup-product-yield-badge').textContent = `+${activeProductYield} Suara / item`;
            if (topupQty) topupQty.value = 1;
            updateTopupSummary();
            openModal('topup-modal');
        });
    });

    // Live Search Filter (candidates + products)
    const searchInput = document.getElementById('arena-search-input');
    const applyLiveSearch = () => {
        const query = (searchInput?.value || '').trim().toLowerCase();
        resetAllFlips();

        visibleCards = allDeckCards.filter((card) => {
            const hay = (card.dataset.searchText || '').toLowerCase();
            return query === '' || hay.includes(query);
        });
        activeDeckIndex = 0;
        renderDeck();

        document.querySelectorAll('#store-section [data-searchable-item]').forEach((card) => {
            const hay = (card.dataset.searchText || '').toLowerCase();
            const isHidden = query !== '' && !hay.includes(query);
            card.classList.toggle('hidden', isHidden);
            card.style.display = isHidden ? 'none' : '';
        });
    };

    searchInput?.addEventListener('input', applyLiveSearch);
    searchInput?.addEventListener('search', applyLiveSearch);
});
</script>
@endpush
