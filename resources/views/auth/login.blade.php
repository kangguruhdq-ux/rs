@extends('layouts.public')

@section('title', 'Masuk Portal Sistem')

@section('content')
<div class="py-12 px-4 sm:px-6 lg:px-8 max-w-md mx-auto">
    <div class="bg-white p-8 rounded-xl shadow-xs border border-slate-200">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Masuk ke Sistem</h2>
            <p class="text-xs text-slate-500 mt-1">Akses portal pasien, dokter, staf medis, atau administrator.</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-4" x-data="{
            loginUser: '{{ old('login', '') }}',
            loginPass: '',
            showPass: false,
            fillDemo(username, password) {
                this.loginUser = username;
                this.loginPass = password;
            }
        }">
            @csrf

            <div>
                <label for="login" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Email atau Username
                </label>
                <input type="text" id="login" name="login" x-model="loginUser" required autofocus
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
                <div class="relative">
                    <input :type="showPass ? 'text' : 'password'" id="password" name="password" x-model="loginPass" required
                        placeholder="Masukkan kata sandi akun"
                        class="w-full pl-3 pr-10 py-2 text-sm border border-slate-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-teal-600 focus:border-teal-600">
                    <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 transition" :title="showPass ? 'Sembunyikan Kata Sandi' : 'Tampilkan Kata Sandi'">
                        <svg x-show="!showPass" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="showPass" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                    </button>
                </div>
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

            {{-- 1-Click Demo Login Helpers --}}
            <div class="pt-4 mt-2 border-t border-slate-100">
                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2 text-center">
                    Klik Cepat Akun Demo (Password: <span class="font-mono text-teal-700 font-bold">Password123!</span>):
                </div>
                <div class="flex flex-wrap gap-1.5 justify-center">
                    <button type="button" @click="fillDemo('superadmin', 'Password123!')" class="px-2.5 py-1 text-[11px] font-bold bg-slate-100 hover:bg-teal-50 text-slate-700 hover:text-teal-800 rounded-md border border-slate-200 transition">
                        Super Admin
                    </button>
                    <button type="button" @click="fillDemo('admin', 'Password123!')" class="px-2.5 py-1 text-[11px] font-bold bg-slate-100 hover:bg-teal-50 text-slate-700 hover:text-teal-800 rounded-md border border-slate-200 transition">
                        Admin
                    </button>
                    <button type="button" @click="fillDemo('dr.hendra', 'Password123!')" class="px-2.5 py-1 text-[11px] font-bold bg-slate-100 hover:bg-teal-50 text-slate-700 hover:text-teal-800 rounded-md border border-slate-200 transition">
                        Dokter (Hendra)
                    </button>
                    <button type="button" @click="fillDemo('dr.pudji', 'Password123!')" class="px-2.5 py-1 text-[11px] font-bold bg-teal-50 hover:bg-teal-100 text-teal-800 rounded-md border border-teal-200 transition">
                        Dokter (dr. Pudji Sp.B)
                    </button>
                    <button type="button" @click="fillDemo('staff.reg', 'Password123!')" class="px-2.5 py-1 text-[11px] font-bold bg-slate-100 hover:bg-teal-50 text-slate-700 hover:text-teal-800 rounded-md border border-slate-200 transition">
                        Pendaftaran (Loket)
                    </button>
                    <button type="button" @click="fillDemo('staff.pharmacy', 'Password123!')" class="px-2.5 py-1 text-[11px] font-bold bg-slate-100 hover:bg-teal-50 text-slate-700 hover:text-teal-800 rounded-md border border-slate-200 transition">
                        Farmasi (Apotek)
                    </button>
                    <button type="button" @click="fillDemo('nurse.maya', 'Password123!')" class="px-2.5 py-1 text-[11px] font-bold bg-slate-100 hover:bg-teal-50 text-slate-700 hover:text-teal-800 rounded-md border border-slate-200 transition">
                        Perawat
                    </button>
                    <button type="button" @click="fillDemo('staff.lab', 'Password123!')" class="px-2.5 py-1 text-[11px] font-bold bg-slate-100 hover:bg-teal-50 text-slate-700 hover:text-teal-800 rounded-md border border-slate-200 transition">
                        Laboratorium
                    </button>
                    <button type="button" @click="fillDemo('staff.radiology', 'Password123!')" class="px-2.5 py-1 text-[11px] font-bold bg-teal-50 hover:bg-teal-100 text-teal-800 rounded-md border border-teal-200 transition">
                        Radiologi
                    </button>
                    <button type="button" @click="fillDemo('staff.cashier', 'Password123!')" class="px-2.5 py-1 text-[11px] font-bold bg-teal-50 hover:bg-teal-100 text-teal-800 rounded-md border border-teal-200 transition">
                        Kasir
                    </button>
                    <button type="button" @click="fillDemo('patient1', 'Password123!')" class="px-2.5 py-1 text-[11px] font-bold bg-slate-100 hover:bg-teal-50 text-slate-700 hover:text-teal-800 rounded-md border border-slate-200 transition">
                        Pasien
                    </button>
                </div>
            </div>
        </form>

        <div class="mt-4 pt-4 border-t border-slate-100 text-center text-xs text-slate-600">
            Belum memiliki nomor rekam medis?
            <a href="{{ route('register') }}" class="font-semibold text-teal-700 hover:underline">
                Daftar sebagai Pasien Baru
            </a>
        </div>
    </div>
</div>
@endsection
