<!DOCTYPE html>
<html lang="id" class="min-h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AjakMain x Inlife Surabaya E-Voting')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ajakmain.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                const saved = localStorage.getItem('ajakmain_theme');
                const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (saved === 'dark' || (!saved && prefersDark)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen flex flex-col overflow-x-hidden bg-gradient-to-br from-[#F6F2FF] via-[#FDF2F8] to-[#F5F3FF] font-sans text-slate-800 antialiased transition-colors duration-300 selection:bg-[#A8207A] selection:text-white dark:from-[#0E091A] dark:via-[#160D26] dark:to-[#120A20] dark:text-slate-100">
    {{-- Soft Ambient Glows --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -left-24 top-12 h-72 w-72 rounded-full bg-[#6D1B7B]/15 blur-3xl dark:bg-[#6D1B7B]/30"></div>
        <div class="absolute -right-24 top-1/3 h-80 w-80 rounded-full bg-[#C21875]/15 blur-3xl dark:bg-[#C21875]/25"></div>
        <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-[#4C1D95]/10 blur-3xl dark:bg-[#4C1D95]/25"></div>
    </div>

    {{-- Full-Width Sticky Navbar (AjakMain Deep Purple -> Magenta Gradient) --}}
    <header class="sticky top-0 z-40 w-full border-b border-white/15 bg-gradient-to-r from-[#2D1458] via-[#6A1B7A] to-[#B01D7A] text-white shadow-lg shadow-purple-950/20 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-2 gap-y-2.5 px-3 py-2.5 sm:gap-3 sm:px-6 sm:py-3 lg:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 group">
                <div class="flex items-center rounded-xl bg-white px-2 py-1 shadow-sm transition group-hover:scale-105 sm:px-2.5">
                    <img src="{{ asset('images/logo-ajakmain.png') }}"
                         alt="AjakMain Vote"
                         class="h-7 w-auto shrink-0 object-contain sm:h-8">
                </div>
                <span class="sr-only">AjakMain Vote</span>
                <div class="hidden md:block leading-tight">
                    <span class="inline-flex items-center rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white ring-1 ring-white/20">
                        E-Voting
                    </span>
                    <p class="mt-0.5 text-[11px] font-semibold text-purple-100/80">inlifesurabaya.com</p>
                </div>
            </a>

            @if (request()->routeIs('home'))
                <div class="order-3 w-full sm:order-2 sm:w-auto sm:flex-1 sm:max-w-xs">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-purple-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input id="arena-search-input"
                               type="search"
                               placeholder="Cari kandidat atau produk..."
                               class="w-full rounded-full border border-white/20 bg-white/15 py-2 pl-10 pr-4 text-xs font-medium text-white placeholder:text-purple-100/75 backdrop-blur-sm focus:border-white/50 focus:bg-white/20 focus:outline-none focus:ring-2 focus:ring-pink-300/40 sm:text-sm">
                    </div>
                </div>
            @endif

            <nav class="order-2 flex min-w-0 flex-wrap items-center justify-end gap-1.5 sm:order-3 sm:gap-3.5">
                {{-- Light / Dark Mode Toggle Button --}}
                <button type="button"
                        id="theme-toggle-btn"
                        aria-label="Ubah mode gelap atau cerah"
                        title="Mode Gelap / Cerah"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/15 text-white ring-1 ring-white/20 transition hover:bg-white/25 sm:h-9 sm:w-9">
                    {{-- Moon icon (shown in Light Mode) --}}
                    <svg id="theme-icon-moon" class="h-4 w-4 block dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                    </svg>
                    {{-- Sun icon (shown in Dark Mode) --}}
                    <svg id="theme-icon-sun" class="h-4 w-4 hidden dark:block text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                    </svg>
                </button>

                @auth
                    {{-- Saldo Suara Pill --}}
                    <span id="navbar-vote-balance"
                          class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full bg-white/15 px-2.5 py-1 text-[11px] font-extrabold text-white ring-1 ring-white/25 backdrop-blur-sm sm:px-3.5 sm:py-1.5 sm:text-xs">
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-300 sm:h-2 sm:w-2"></span>
                        <span>Saldo: {{ number_format(auth()->user()->vote_balance, 0, ',', '.') }} suara</span>
                    </span>

                    <a href="{{ route('admin.sales') }}"
                       class="whitespace-nowrap text-[11px] font-bold transition {{ request()->routeIs('admin.sales') ? 'text-amber-200 underline underline-offset-4' : 'text-purple-100 hover:text-white' }} sm:text-sm">
                        Demo Admin
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="inline shrink-0">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center rounded-full bg-white px-3 py-1 text-[11px] font-extrabold text-[#4B146B] shadow-sm transition hover:bg-pink-50 sm:px-4 sm:py-1.5 sm:text-sm">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('admin.sales') }}"
                       class="whitespace-nowrap text-[11px] font-bold transition {{ request()->routeIs('admin.sales') ? 'text-amber-200 underline underline-offset-4' : 'text-purple-100 hover:text-white' }} sm:text-sm">
                        Demo Admin
                    </a>

                    <a href="{{ route('login') }}"
                       class="inline-flex items-center rounded-full bg-white px-4 py-1.5 text-[11px] font-extrabold text-[#4B146B] shadow-md transition hover:bg-pink-50 sm:px-5 sm:py-2 sm:text-sm">
                        Masuk
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Flash Notifications --}}
    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mt-4 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/95 p-4 text-emerald-900 shadow-sm dark:border-emerald-500/30 dark:bg-emerald-950/60 dark:text-emerald-200">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-sm font-semibold leading-relaxed">{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="mt-4 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50/95 p-4 text-rose-900 shadow-sm dark:border-rose-500/30 dark:bg-rose-950/60 dark:text-rose-200">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-rose-600 dark:text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <div class="text-sm font-semibold leading-relaxed">{{ session('error') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-2xl border border-rose-200 bg-rose-50/95 p-4 text-rose-900 shadow-sm dark:border-rose-500/30 dark:bg-rose-950/60 dark:text-rose-200">
                <div class="flex items-center gap-2 text-sm font-bold text-rose-800 dark:text-rose-200">
                    <svg class="h-5 w-5 shrink-0 text-rose-600 dark:text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <span>Mohon periksa kembali input Anda:</span>
                </div>
                <ul class="mt-2 list-disc space-y-1 pl-7 text-sm font-medium text-rose-700 dark:text-rose-300">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <main class="mx-auto w-full min-w-0 max-w-7xl flex-1 px-3 py-5 sm:px-6 sm:py-8 lg:px-8">
        @yield('content')
    </main>

    {{-- Full-Width Footer --}}
    <footer class="mt-10 border-t border-purple-100 bg-white/80 backdrop-blur-md transition-colors dark:border-purple-900/40 dark:bg-[#140D22]/85">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-6 text-center sm:flex-row sm:px-6 sm:text-left lg:px-8">
            <div class="flex items-center gap-2.5">
                <div class="rounded-lg bg-white px-2 py-0.5 shadow-sm">
                    <img src="{{ asset('images/logo-ajakmain.png') }}" alt="Logo AjakMain" class="h-7 w-auto object-contain">
                </div>
                <img src="{{ asset('images/mascot-ajakmain.png') }}" alt="Maskot AjakMain" class="h-8 w-8 object-contain">
                <div>
                    <p class="text-sm font-extrabold text-slate-900 dark:text-white">AjakMain x Inlife Surabaya E-Voting</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Platform E-Voting &amp; Konversi Penjualan &bull; inlifesurabaya.com</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-4 text-xs font-bold text-slate-500 dark:text-slate-400">
                <a href="{{ route('home') }}#leaderboard" class="hover:text-[#A8207A] dark:hover:text-pink-400">Leaderboard</a>
                <a href="{{ route('home') }}#store-section" class="hover:text-[#A8207A] dark:hover:text-pink-400">Top-Up Saldo</a>
                <a href="{{ route('home') }}#supporters-feed" class="hover:text-[#A8207A] dark:hover:text-pink-400">Dukungan Terbaru</a>
                <a href="{{ route('admin.sales') }}" class="text-[#7B1FA2] hover:text-[#A8207A] dark:text-pink-400">Demo Sales Dashboard</a>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('theme-toggle-btn');
            btn?.addEventListener('click', () => {
                const isDark = document.documentElement.classList.toggle('dark');
                try {
                    localStorage.setItem('ajakmain_theme', isDark ? 'dark' : 'light');
                } catch (e) {}
            });

            document.addEventListener('submit', (e) => {
                if (e.defaultPrevented) return;
                const form = e.target;
                if (!(form instanceof HTMLFormElement)) return;
                if ((form.method || '').toUpperCase() !== 'POST') return;

                const submitBtn = form.querySelector('button[type="submit"]:not([disabled])');
                if (!submitBtn) return;

                if (submitBtn.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }
                submitBtn.dataset.submitting = '1';
                submitBtn.classList.add('opacity-75', 'cursor-wait', 'pointer-events-none');
                submitBtn.setAttribute('aria-busy', 'true');

                const originalText = submitBtn.textContent.trim();
                const isCompact = submitBtn.offsetWidth < 110;
                submitBtn.innerHTML = `<svg class="mr-1.5 inline h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path></svg><span>${isCompact ? (originalText || 'Proses...') : 'Memproses...'}</span>`;
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
