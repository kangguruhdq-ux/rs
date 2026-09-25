@extends('layouts.portal')

@section('title', 'Edit Pengguna: ' . $user->name)
@section('page-title', 'Edit Akun Pengguna')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Edit Akun Pengguna</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui nama, peran hak akses, status aktif/tangguh, atau reset kata sandi.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
            &larr; Kembali ke Daftar
        </a>
    </div>

    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 rounded-2xl text-xs text-red-700 space-y-1">
            <div class="font-bold flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Terjadi kesalahan validasi:
            </div>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 md:p-8">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nama Lengkap --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nama Lengkap & Gelar <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                </div>

                {{-- Username --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Username <span class="text-red-500">*</span></label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-mono focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Alamat Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                </div>

                {{-- Peran / Role --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Peran (Role Akses) <span class="text-red-500">*</span></label>
                    <select name="role" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                        @foreach($roles as $val => $lbl)
                            <option value="{{ $val }}" {{ old('role', $user->role) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- No Telepon --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">No. HP / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Cth: 081234567890" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-mono focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                </div>

                {{-- Password Baru (Opsional) --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Ganti Kata Sandi (Kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" minlength="8" placeholder="Masukkan password baru minimal 8 karakter..." class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-mono focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                </div>

                {{-- Status Akun (Aktif / Suspend) --}}
                <div class="md:col-span-2 p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3" x-data="{ suspended: {{ $user->is_suspended ? 'true' : 'false' }} }">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_suspended" value="1" x-model="suspended" class="w-4 h-4 rounded text-red-600 focus:ring-red-500 border-slate-300">
                        <div>
                            <span class="text-xs font-bold text-slate-900 block">Tangguhkan Akun Ini (Suspended)</span>
                            <span class="text-[11px] text-slate-500 block">Akun yang ditangguhkan tidak akan dapat login ke seluruh portal sistem.</span>
                        </div>
                    </label>

                    <div x-show="suspended" x-cloak class="pt-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Alasan Penangguhan</label>
                        <input type="text" name="suspension_reason" value="{{ old('suspension_reason', $user->suspension_reason) }}" placeholder="Cth: Investigasi pelanggaran keamanan data" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <span class="text-xs text-slate-400">Terdaftar sejak: {{ $user->created_at->format('d M Y H:i') }}</span>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 border border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-xs transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
