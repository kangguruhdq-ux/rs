@extends('layouts.portal')

@section('title', 'Manajemen Pengguna & Hak Akses')
@section('page-title', 'Manajemen Akun Pengguna')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Kelola Akun Pengguna</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola identitas, hak akses (roles), reset kata sandi, dan status aktif/penangguhan akun.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold shadow-xs transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Pengguna Baru
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    @if(isset($stats))
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-400 block uppercase tracking-wider">Total Pengguna</span>
            <span class="text-2xl font-extrabold text-slate-900 font-mono mt-1 block">{{ number_format($stats['total']) }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-emerald-600 block uppercase tracking-wider">Aktif Normal</span>
            <span class="text-2xl font-extrabold text-emerald-700 font-mono mt-1 block">{{ number_format($stats['active']) }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-red-600 block uppercase tracking-wider">Ditangguhkan (Suspend)</span>
            <span class="text-2xl font-extrabold text-red-700 font-mono mt-1 block">{{ number_format($stats['suspended']) }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-purple-600 block uppercase tracking-wider">Staf & Tenaga Medis</span>
            <span class="text-2xl font-extrabold text-purple-700 font-mono mt-1 block">{{ number_format($stats['staff']) }}</span>
        </div>
    </div>
    @endif

    {{-- Alerts --}}
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl text-xs space-y-1">
            @foreach($errors->all() as $err)
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-red-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span>{{ $err }}</span>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Filter Bar --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-56">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, username, email, atau no HP..." class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>

            <div class="w-full sm:w-44">
                <select name="role" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                    <option value="">Semua Peran (Roles)</option>
                    <option value="SUPER_ADMIN" {{ request('role') == 'SUPER_ADMIN' ? 'selected' : '' }}>SUPER_ADMIN</option>
                    <option value="ADMIN" {{ request('role') == 'ADMIN' ? 'selected' : '' }}>ADMIN</option>
                    <option value="DOCTOR" {{ request('role') == 'DOCTOR' ? 'selected' : '' }}>DOCTOR</option>
                    <option value="NURSE" {{ request('role') == 'NURSE' ? 'selected' : '' }}>NURSE</option>
                    <option value="PHARMACY" {{ request('role') == 'PHARMACY' ? 'selected' : '' }}>PHARMACY</option>
                    <option value="LABORATORY" {{ request('role') == 'LABORATORY' ? 'selected' : '' }}>LABORATORY</option>
                    <option value="REGISTRATION" {{ request('role') == 'REGISTRATION' ? 'selected' : '' }}>REGISTRATION</option>
                    <option value="PATIENT" {{ request('role') == 'PATIENT' ? 'selected' : '' }}>PATIENT</option>
                </select>
            </div>

            <div class="w-full sm:w-36">
                <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                    <option value="">Semua Status</option>
                    <option value="ACTIVE" {{ request('status') == 'ACTIVE' ? 'selected' : '' }}>Aktif</option>
                    <option value="SUSPENDED" {{ request('status') == 'SUSPENDED' ? 'selected' : '' }}>Ditangguhkan</option>
                </select>
            </div>

            <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-xl transition-colors">
                Filter
            </button>

            @if(request('search') || request('role') || request('status'))
                <a href="{{ route('admin.users.index') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-50 text-slate-600 font-semibold text-xs rounded-xl transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Users Table --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($users->isEmpty())
            <div class="p-12 text-center text-slate-400 text-xs">
                Tidak ada data pengguna yang sesuai dengan filter pencarian.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Nama Lengkap</th>
                            <th class="px-6 py-4">Username & Email</th>
                            <th class="px-6 py-4">Peran (Role)</th>
                            <th class="px-6 py-4 text-center">Status Akun</th>
                            <th class="px-6 py-4">Waktu Terdaftar</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($users as $u)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs shrink-0 border border-slate-200">
                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900 leading-tight">{{ $u->name }}</div>
                                            @if($u->phone)
                                                <div class="text-[11px] text-slate-400 font-mono mt-0.5">{{ $u->phone }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <div class="font-mono text-slate-800 font-bold">{{ $u->username }}</div>
                                    <div class="text-slate-400">{{ $u->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $roleBadge = match($u->role) {
                                            'SUPER_ADMIN' => 'bg-purple-50 text-purple-700 border-purple-200',
                                            'ADMIN' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'DOCTOR' => 'bg-teal-50 text-teal-700 border-teal-200',
                                            'PATIENT' => 'bg-slate-100 text-slate-700 border-slate-200',
                                            default => 'bg-amber-50 text-amber-700 border-amber-200',
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-mono font-bold border {{ $roleBadge }}">
                                        {{ $u->role }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @if($u->is_suspended)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200" title="{{ $u->suspension_reason }}">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                            Ditangguhkan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Aktif Normal
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs whitespace-nowrap text-slate-500 font-mono">
                                    {{ $u->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.users.edit', $u) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 font-semibold text-xs transition-colors">
                                            Edit
                                        </a>

                                        @if(Auth::id() !== $u->id)
                                            <form method="POST" action="{{ route('admin.users.toggle-suspension', $u) }}" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin {{ $u->is_suspended ? 'mengaktifkan kembali' : 'menangguhkan (suspend)' }} akun pengguna {{ $u->name }}?')">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-lg border {{ $u->is_suspended ? 'border-emerald-300 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'border-amber-300 bg-amber-50 text-amber-700 hover:bg-amber-100' }} font-bold text-xs transition-colors">
                                                    {{ $u->is_suspended ? 'Buka Suspend' : 'Suspend' }}
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline-block" onsubmit="return confirm('Hapus akun {{ $u->username }} secara permanen? Seluruh relasi data akan dibersihkan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-bold text-xs transition-colors">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-400 italic px-2">Akun Anda</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
