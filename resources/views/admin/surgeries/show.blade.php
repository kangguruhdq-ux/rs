@extends('layouts.portal')

@section('title', 'Penjadwalan Operasi ' . $surgery->surgery_number)
@section('page-title', 'Detail & Penjadwalan Kamar Operasi')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.surgeries.index') }}" class="text-slate-400 hover:text-slate-600 text-xs font-semibold">&larr; Kembali</a>
                <span class="text-slate-300">|</span>
                <span class="font-mono font-bold text-slate-800 text-sm">{{ $surgery->surgery_number }}</span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                    @if($surgery->status === 'COMPLETED') bg-emerald-100 text-emerald-800
                    @elseif($surgery->status === 'IN_PROGRESS') bg-rose-100 text-rose-800 animate-pulse
                    @elseif($surgery->status === 'RECOVERY') bg-amber-100 text-amber-800
                    @elseif($surgery->status === 'READY') bg-teal-100 text-teal-800
                    @elseif($surgery->status === 'SCHEDULED') bg-purple-100 text-purple-800
                    @elseif($surgery->status === 'CANCELLED') bg-slate-100 text-slate-700
                    @else bg-blue-100 text-blue-800 @endif">
                    {{ $surgery->status }}
                </span>
            </div>
            <h2 class="text-xl font-black text-slate-900 mt-2">{{ $surgery->procedure_name }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pasien: <span class="font-bold text-slate-700">{{ $surgery->patient->full_name }}</span> ({{ $surgery->patient->patient_number }}) &bull; Diagnosis: {{ $surgery->diagnosis }}</p>
        </div>
        <div class="flex items-center gap-2">
            @if($surgery->operatingRoom)
                <span class="px-3 py-1.5 bg-purple-50 text-purple-700 border border-purple-200 rounded-xl text-xs font-bold font-mono">
                    {{ $surgery->operatingRoom->code }} - {{ $surgery->operatingRoom->name }}
                </span>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-800 space-y-1">
            <div class="font-bold">Gagal Menyimpan Jadwal:</div>
            @foreach($errors->all() as $err)
                <div>&bull; {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left: Surgery Clinical Overview -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3 text-xs">
                <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Informasi Rencana Operasi</h3>

                <div>
                    <span class="text-slate-400 block text-[10px] font-bold uppercase">Dokter Operator Utama</span>
                    <span class="font-semibold text-slate-800 text-xs">{{ $surgery->doctor->user->name ?? '-' }}</span>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase">Kategori</span>
                        <span class="font-medium text-slate-700">{{ $surgery->procedure_category }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase">Prioritas</span>
                        <span class="font-semibold {{ $surgery->priority === 'EMERGENCY' ? 'text-rose-600' : 'text-slate-700' }}">{{ $surgery->priority }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase">Tipe Anestesi</span>
                        <span class="font-medium text-slate-700">{{ $surgery->anesthesia_type }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase">Estimasi Durasi</span>
                        <span class="font-mono text-slate-700">{{ $surgery->estimated_duration_minutes }} menit</span>
                    </div>
                </div>

                <div>
                    <span class="text-slate-400 block text-[10px] font-bold uppercase">Tanggal Usulan</span>
                    <span class="font-medium text-slate-700">{{ $surgery->proposed_date->format('d F Y') }}</span>
                </div>

                @if($surgery->indication)
                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase">Indikasi Medis</span>
                        <p class="text-slate-600 text-xs mt-0.5">{{ $surgery->indication }}</p>
                    </div>
                @endif
            </div>

            <!-- Pre-Op & Consent Status Cards -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4 text-xs">
                <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Kesiapan Pra-Bedah</h3>

                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-bold text-slate-800">Checklist Pra-Operasi</div>
                        <div class="text-[11px] text-slate-500">Status kelayakan klinis</div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                        {{ $surgery->preop?->readiness_status === 'CLEARED' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $surgery->preop?->readiness_status ?? 'NOT_READY' }}
                    </span>
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-bold text-slate-800">Informed Consent</div>
                        <div class="text-[11px] text-slate-500">Persetujuan tindakan medis</div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                        {{ $surgery->consent?->consent_status === 'ACCEPTED' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $surgery->consent?->consent_status ?? 'PENDING' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Right: Scheduling & Team Assignment Form (Admin Operational Responsibility) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                <div class="border-b border-slate-100 pb-4 mb-5 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Alokasi Kamar Operasi & Penjadwalan Waktu</h3>
                        <p class="text-xs text-slate-500">Atur ruangan bedah dan waktu pelaksanaan dengan verifikasi anti-konflik otomatis.</p>
                    </div>
                </div>

                <form action="{{ route('admin.surgeries.schedule', $surgery) }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Kamar Operasi (Operating Room) *</label>
                        <select name="operating_room_id" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-purple-500">
                            <option value="">-- Pilih Kamar Operasi Tersedia --</option>
                            @foreach($operatingRooms as $or)
                                <option value="{{ $or->id }}" {{ old('operating_room_id', $surgery->operating_room_id) == $or->id ? 'selected' : '' }}>
                                    {{ $or->code }} - {{ $or->name }} ({{ $or->room_type }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Waktu Mulai Operasi *</label>
                            <input type="datetime-local" name="scheduled_start_time" value="{{ old('scheduled_start_time', $surgery->scheduled_start_time ? $surgery->scheduled_start_time->format('Y-m-d\TH:i') : '') }}" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono focus:ring-2 focus:ring-purple-500">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Waktu Selesai Operasi *</label>
                            <input type="datetime-local" name="scheduled_end_time" value="{{ old('scheduled_end_time', $surgery->scheduled_end_time ? $surgery->scheduled_end_time->format('Y-m-d\TH:i') : '') }}" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono focus:ring-2 focus:ring-purple-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Dokter Spesialis Anestesi (Anesthesiologist)</label>
                        <select name="anesthesiologist_id" class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-purple-500">
                            <option value="">-- Pilih Dokter Anestesi (Opsional) --</option>
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}" {{ old('anesthesiologist_id', $surgery->anesthesiologist_id) == $doc->id ? 'selected' : '' }}>
                                    {{ $doc->user->name }} ({{ $doc->specialization }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Surgical Team Members Assignment -->
                    <div class="border-t border-slate-100 pt-4 space-y-3">
                        <h4 class="text-xs font-bold text-slate-800">Alokasi Anggota Tim Kamar Bedah</h4>

                        <div class="space-y-3">
                            <div class="grid grid-cols-2 gap-3 p-3 bg-slate-50 rounded-xl">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Perawat Instrumen (Scrub Nurse)</label>
                                    <select name="team_members[0][user_id]" class="w-full text-xs rounded-lg border border-slate-200 px-3 py-1.5">
                                        <option value="">-- Pilih Petugas --</option>
                                        @foreach($staffUsers as $usr)
                                            <option value="{{ $usr->id }}">{{ $usr->name }} ({{ $usr->role }})</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="team_members[0][role]" value="SCRUB_NURSE">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Perawat Sirkuler (Circulating Nurse)</label>
                                    <select name="team_members[1][user_id]" class="w-full text-xs rounded-lg border border-slate-200 px-3 py-1.5">
                                        <option value="">-- Pilih Petugas --</option>
                                        @foreach($staffUsers as $usr)
                                            <option value="{{ $usr->id }}">{{ $usr->name }} ({{ $usr->role }})</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="team_members[1][role]" value="CIRCULATING_NURSE">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                        <span class="text-[11px] text-slate-400">Pemberitahuan: Jadwal akan divalidasi langsung terhadap jadwal kamar yang sudah terisi.</span>
                        <button type="submit" class="px-5 py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-semibold text-xs rounded-xl shadow-xs transition">
                            Simpan & Tetapkan Jadwal Operasi
                        </button>
                    </div>
                </form>
            </div>

            <!-- Current Team Members Display -->
            @if($surgery->teamMembers->isNotEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                    <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2 mb-3">Tim Bedah Terdaftar</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        @foreach($surgery->teamMembers as $tm)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                                <div>
                                    <span class="font-bold text-slate-800 block">{{ $tm->user->name ?? '-' }}</span>
                                    <span class="text-[10px] text-purple-600 font-semibold uppercase">{{ str_replace('_', ' ', $tm->role) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

    </div>

</div>
@endsection
