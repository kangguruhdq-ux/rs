@extends('layouts.public')

@section('title', 'Masuk Portal Sistem')

@section('content')
<div class="py-12 px-4 sm:px-6 lg:px-8 max-w-md mx-auto">
    <div class="bg-white p-8 rounded-xl shadow-xs border border-slate-200">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Masuk ke Sistem</h2>
            <p class="text-xs text-slate-500 mt-1">Akses portal pasien, dokter, staf medis, atau administrator.</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="login" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Email atau Username
                </label>
                <input type="text" id="login" name="login" value="{{ old('login') }}" required autofocus
                    placeholder="nama@email.com atau username"
                    class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-teal-600 focus:border-teal-600">
                @error('login')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Kata Sandi (Password)
                </label>
                <input type="password" id="password" name="password" required
                    placeholder="Masukkan kata sandi akun"
                    class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-teal-600 focus:border-teal-600">
                @error('password')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 bg-teal-700 hover:bg-teal-800 text-white font-semibold text-sm rounded-lg transition shadow-xs">
                Masuk ke Portal &rarr;
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-slate-100 text-center text-xs text-slate-600">
            Belum memiliki nomor rekam medis?
            <a href="{{ route('register') }}" class="font-semibold text-teal-700 hover:underline">
                Daftar sebagai Pasien Baru
            </a>
        </div>
    </div>
</div>
@endsection
