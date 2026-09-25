@extends('layouts.portal')

@section('title', 'Manajemen Pengguna & Hak Akses')
@section('page-title', 'Manajemen Akun Pengguna')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Akun Pengguna Sistem</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola akses, peran (roles), dan status penangguhan (suspension) akun pengguna rumah sakit.</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-56">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, username, atau email..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>

            <div class="w-full sm:w-48">
                <select name="role" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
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

            <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-lg transition-colors">
                Filter
            </button>

            @if(request('search') || request('role'))
                <a href="{{ route('admin.users.index') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-50 text-slate-600 font-semibold text-xs rounded-lg transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Table -->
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
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 font-bold text-slate-900">
                                    {{ $u->name }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <div class="font-mono text-slate-800 font-semibold">{{ $u->username }}</div>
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
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                            Ditangguhkan (Suspended)
                                        </span>
                                    @else
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                            Aktif Normal
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs whitespace-nowrap">
                                    {{ $u->created_at->format('d/m/Y H:i') }}
                                </td>
                                    @if(Auth::id() !== $u->id)
                                        <div class="flex items-center justify-end gap-2">
                                            <form method="POST" action="{{ route('admin.users.toggle-suspension', $u) }}" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status penangguhan akun ini?')">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1 rounded-lg border {{ $u->is_suspended ? 'border-emerald-300 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'border-amber-300 bg-amber-50 text-amber-700 hover:bg-amber-100' }} font-bold text-xs transition-colors">
                                                    {{ $u->is_suspended ? 'Buka Suspend' : 'Suspend' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline-block" onsubmit="return confirm('Hapus akun {{ $u->username }} secara permanen?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-bold text-xs transition-colors">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Akun Anda</span>
                                    @endif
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
