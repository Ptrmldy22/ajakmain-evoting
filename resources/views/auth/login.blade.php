@extends('layouts.app')

@section('title', 'Masuk — AjakMain Vote')

@section('content')
    <section class="mx-auto max-w-md py-6 sm:py-10">
        <div class="overflow-hidden rounded-[28px] border border-white/90 bg-white/95 p-6 shadow-[0_22px_50px_-14px_rgba(106,27,122,0.22)] backdrop-blur-md transition-colors sm:p-8 dark:border-purple-500/30 dark:bg-[#1B132B]/95 dark:shadow-[0_22px_50px_-14px_rgba(0,0,0,0.65)]">
            <div class="text-center">
                <img src="{{ asset('images/mascot-ajakmain.png') }}" alt="Maskot AjakMain" class="mx-auto h-24 w-24 object-contain animate-mascot">
                <span class="mt-2 inline-flex items-center rounded-full bg-purple-100 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-[#6A1B7A] dark:bg-purple-900/40 dark:text-fuchsia-300">
                    Akun Pemilih
                </span>
                <h1 class="mt-2.5 text-2xl font-extrabold text-slate-900 dark:text-white">Masuk ke AjakMain Vote</h1>
                <p class="mt-1 text-xs text-slate-500 dark:text-purple-200/70">
                    Kelola Saldo Suara kamu dan dukung kreator favorit Surabaya.
                </p>
            </div>

            <form action="{{ route('login.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Email</label>
                    <input id="email"
                           name="email"
                           type="email"
                           required
                           value="{{ old('email') }}"
                           placeholder="nama@email.com"
                           class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-fuchsia-200 dark:border-purple-500/30 dark:bg-white/5 dark:text-white dark:placeholder-purple-300/40 dark:focus:border-fuchsia-400 dark:focus:bg-white/10 dark:focus:ring-fuchsia-500/30">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Password</label>
                    <input id="password"
                           name="password"
                           type="password"
                           required
                           placeholder="••••••••"
                           class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-fuchsia-200 dark:border-purple-500/30 dark:bg-white/5 dark:text-white dark:placeholder-purple-300/40 dark:focus:border-fuchsia-400 dark:focus:bg-white/10 dark:focus:ring-fuchsia-500/30">
                </div>

                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 dark:text-purple-200/80">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#B01D7A] focus:ring-[#B01D7A] dark:border-purple-500/40 dark:bg-white/10">
                    <span>Ingat saya</span>
                </label>

                <button type="submit"
                        class="w-full rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875] px-5 py-3 text-sm font-extrabold text-white shadow-md shadow-fuchsia-700/25 transition hover:brightness-110">
                    Masuk
                </button>
            </form>

            <p class="mt-5 text-center text-xs font-semibold text-slate-500 dark:text-purple-200/70">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-extrabold text-[#B01D7A] hover:underline dark:text-fuchsia-300">Daftar</a>
            </p>
        </div>
    </section>
@endsection
