@extends('layouts.app')

@section('title', 'Daftar Akun — AjakMain Vote')

@section('content')
    <section class="mx-auto max-w-md py-6 sm:py-10">
        <div class="overflow-hidden rounded-[28px] border border-white/90 bg-white/95 p-6 shadow-[0_22px_50px_-14px_rgba(106,27,122,0.22)] backdrop-blur-md transition-colors sm:p-8 dark:border-purple-500/30 dark:bg-[#1B132B]/95 dark:shadow-[0_22px_50px_-14px_rgba(0,0,0,0.65)]">
            <div class="text-center">
                <img src="{{ asset('images/mascot-ajakmain.png') }}" alt="Maskot AjakMain" class="mx-auto h-20 w-20 object-contain animate-mascot">
                <h1 class="mt-2 text-2xl font-extrabold text-slate-900 dark:text-white">Buat Akun Pemilih</h1>
                <p class="mt-1 text-xs text-slate-500 dark:text-purple-200/70">
                    Top-up Saldo Suara lewat pembelian Paket Ballot atau Merchandise AjakMain.
                </p>
            </div>

            <form action="{{ route('register.store') }}" method="POST" class="mt-6 space-y-3.5">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Nama Lengkap</label>
                    <input id="name"
                           name="name"
                           type="text"
                           required
                           value="{{ old('name') }}"
                           placeholder="Contoh: Raka Pratama"
                           class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-fuchsia-200 dark:border-purple-500/30 dark:bg-white/5 dark:text-white dark:placeholder-purple-300/40 dark:focus:border-fuchsia-400 dark:focus:bg-white/10 dark:focus:ring-fuchsia-500/30">
                </div>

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
                           placeholder="Minimal 6 karakter"
                           class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-fuchsia-200 dark:border-purple-500/30 dark:bg-white/5 dark:text-white dark:placeholder-purple-300/40 dark:focus:border-fuchsia-400 dark:focus:bg-white/10 dark:focus:ring-fuchsia-500/30">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 dark:text-purple-100">Konfirmasi Password</label>
                    <input id="password_confirmation"
                           name="password_confirmation"
                           type="password"
                           required
                           placeholder="Ulangi password"
                           class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-[#B01D7A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-fuchsia-200 dark:border-purple-500/30 dark:bg-white/5 dark:text-white dark:placeholder-purple-300/40 dark:focus:border-fuchsia-400 dark:focus:bg-white/10 dark:focus:ring-fuchsia-500/30">
                </div>

                <button type="submit"
                        class="w-full rounded-full bg-gradient-to-r from-[#6D1B7B] to-[#C21875] px-5 py-3 text-sm font-extrabold text-white shadow-md shadow-fuchsia-700/25 transition hover:brightness-110">
                    Daftar &amp; Masuk
                </button>
            </form>

            <p class="mt-5 text-center text-xs font-semibold text-slate-500 dark:text-purple-200/70">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-extrabold text-[#B01D7A] hover:underline dark:text-fuchsia-300">Masuk di sini</a>
            </p>
        </div>
    </section>
@endsection
