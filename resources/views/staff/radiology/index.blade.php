@extends('layouts.portal')

@section('title', 'Instalasi Radiologi & Imaging')
@section('page_title', 'Radiologi & Diagnostik Imaging')

@section('content')
<div class="space-y-6" x-data="{ newOrderModal: false }">
    {{-- Header & Create Action --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Antrean & Layanan Radiologi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola alur pemeriksaan Rontgen X-Ray, CT-Scan, USG, interpretasi ekspertise, dan verifikasi hasil.</p>
        </div>
        <div class="flex items-center gap-2">
            <button @click="newOrderModal = true" type="button" class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition shadow-xs">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Buat Order Radiologi
            </button>
        </div>
    </div>

    {{-- Metrics Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Permintaan</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $counts['all'] }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Semua riwayat order</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-blue-100 shadow-2xs">
            <div class="text-[11px] font-bold text-blue-600 uppercase tracking-wider">Menunggu / Dijadwalkan</div>
            <div class="text-2xl font-black text-blue-700 mt-1">{{ $counts['ordered'] + $counts['scheduled'] }}</div>
            <div class="text-[11px] text-blue-500 mt-0.5">{{ $counts['ordered'] }} baru &bull; {{ $counts['scheduled'] }} terjadwal</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-amber-100 shadow-2xs">
            <div class="text-[11px] font-bold text-amber-600 uppercase tracking-wider">Dalam Proses / Ekspertise</div>
            <div class="text-2xl font-black text-amber-700 mt-1">{{ $counts['checked_in'] + $counts['in_progress'] + $counts['result_pending'] }}</div>
            <div class="text-[11px] text-amber-500 mt-0.5">{{ $counts['in_progress'] }} scan &bull; {{ $counts['result_pending'] }} analisa</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-emerald-100 shadow-2xs">
            <div class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">Selesai & Diverifikasi</div>
            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $counts['completed'] }}</div>
            <div class="text-[11px] text-emerald-500 mt-0.5">Hasil ekspertise final</div>
        </div>
    </div>

    {{-- Filter Tabs & Search --}}
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs space-y-3">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            {{-- Status Tabs --}}
            <div class="flex flex-wrap items-center gap-1.5 overflow-x-auto pb-1">
                @php
                    $tabs = [
                        'ALL' => ['label' => 'Semua', 'count' => $counts['all']],
                        'ORDERED' => ['label' => 'Baru Masuk', 'count' => $counts['ordered']],
                        'SCHEDULED' => ['label' => 'Terjadwal', 'count' => $counts['scheduled']],
                        'CHECKED_IN' => ['label' => 'Check-In', 'count' => $counts['checked_in']],
                        'IN_PROGRESS' => ['label' => 'Pemeriksaan', 'count' => $counts['in_progress']],
                        'RESULT_PENDING' => ['label' => 'Menunggu Verifikasi', 'count' => $counts['result_pending']],
                        'COMPLETED' => ['label' => 'Selesai', 'count' => $counts['completed']],
                        'CANCELLED' => ['label' => 'Dibatalkan', 'count' => $counts['cancelled']],
                    ];
                @endphp

                @foreach($tabs as $tabKey => $tabVal)
                    <a href="{{ route('staff.radiology.index', array_merge(request()->query(), ['status' => $tabKey, 'page' => 1])) }}"
                       class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 whitespace-nowrap {{ $status === $tabKey ? 'bg-teal-700 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        <span>{{ $tabVal['label'] }}</span>
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] font-mono {{ $status === $tabKey ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                            {{ $tabVal['count'] }}
                        </span>
                    </a>
                @endforeach
            </div>

            {{-- Search Bar --}}
            <form method="GET" action="{{ route('staff.radiology.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="relative w-full sm:w-64">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Rad, RM, nama..." class="w-full text-xs pl-8 pr-3 py-2 border border-slate-300 rounded-xl focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                    <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <button type="submit" class="px-3 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition">
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('staff.radiology.index', ['status' => $status]) }}" class="px-2 py-2 text-xs text-rose-600 hover:bg-rose-50 rounded-xl transition">Reset</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Orders Table --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs">
        @if($orders->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <div class="text-slate-500 font-bold text-sm">Tidak ada permintaan radiologi</div>
                <div class="text-xs text-slate-400 mt-1">Belum ada order radiologi untuk kriteria status ini.</div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3.5">No. Order & Prioritas</th>
                            <th class="px-5 py-3.5">Pasien</th>
                            <th class="px-5 py-3.5">Jenis Pemeriksaan</th>
                            <th class="px-5 py-3.5">Dokter Perujuk</th>
                            <th class="px-5 py-3.5">Status Alur</th>
                            <th class="px-5 py-3.5">Waktu</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($orders as $o)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="font-mono font-bold text-slate-900">{{ $o->order_number }}</div>
                                    <div class="mt-1">
                                        @if($o->priority === 'STAT')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200 animate-pulse">STAT CITO</span>
                                        @elseif($o->priority === 'URGENT')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">URGENT</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-600">ROUTINE</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-bold text-slate-900">{{ $o->patient->full_name }}</div>
                                    <div class="text-[11px] font-mono text-slate-400">RM: {{ $o->patient->patient_number }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-slate-800">{{ $o->exam_type }}</div>
                                    <div class="text-[11px] text-slate-500 truncate max-w-xs">{{ $o->clinical_indication }}</div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="text-slate-800 font-medium">{{ $o->doctor?->full_name ?? 'Dokter Jaga' }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $o->doctor?->specialization ?? 'Klinis' }}</div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @php
                                        $badgeClasses = match($o->status) {
                                            'ORDERED' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'SCHEDULED' => 'bg-purple-50 text-purple-700 border-purple-200',
                                            'CHECKED_IN' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
                                            'IN_PROGRESS' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            'RESULT_PENDING' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                            'COMPLETED' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'CANCELLED' => 'bg-rose-50 text-rose-700 border-rose-200',
                                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                                        };
                                        $label = match($o->status) {
                                            'ORDERED' => 'Baru Masuk',
                                            'SCHEDULED' => 'Terjadwal',
                                            'CHECKED_IN' => 'Check-In',
                                            'IN_PROGRESS' => 'Pemeriksaan',
                                            'RESULT_PENDING' => 'Ekspertise Siap',
                                            'COMPLETED' => 'Selesai (Verified)',
                                            'CANCELLED' => 'Dibatalkan',
                                            default => $o->status,
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $badgeClasses }}">
                                        {{ $label }}
                                    </span>
                                    @if($o->result && $o->result->is_amended)
                                        <span class="ml-1 px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-100 text-amber-800" title="Hasil pernah dikoreksi">AMENDED</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-slate-500">
                                    <div>{{ $o->created_at->format('d/m/Y') }}</div>
                                    <div class="text-[10px] font-mono text-slate-400">{{ $o->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('staff.radiology.show', $o) }}" class="px-3 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs transition">
                                            Buka Alur &rarr;
                                        </a>
                                        @if($o->result && $o->result->file_path)
                                            <a href="{{ route('staff.radiology.download', $o) }}" class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 transition" title="Unduh Berkas Citra">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    {{-- Create Order Modal --}}
    <div x-show="newOrderModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto p-4 sm:p-6 md:p-10 flex items-center justify-center">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="newOrderModal = false"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-xl w-full p-6 border border-slate-200 overflow-hidden">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Buat Permintaan Radiologi Baru</h3>
                <button @click="newOrderModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('staff.radiology.store') }}" class="space-y-4 mt-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Pasien <span class="text-rose-500">*</span></label>
                    <select name="patient_id" required class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 focus:ring-1 focus:ring-teal-500">
                        <option value="">-- Pilih Pasien Terdaftar --</option>
                        @foreach($patients as $p)
                            <option value="{{ $p->id }}">{{ $p->full_name }} (RM: {{ $p->patient_number }}) - NIK: {{ $p->nik }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Dokter Perujuk</label>
                        <select name="doctor_id" class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 focus:ring-1 focus:ring-teal-500">
                            <option value="">-- Dokter Jaga / On-Duty --</option>
                            @foreach($doctors as $d)
                                <option value="{{ $d->id }}">{{ $d->full_name }} ({{ $d->specialization }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Prioritas Pemeriksaan <span class="text-rose-500">*</span></label>
                        <select name="priority" required class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 focus:ring-1 focus:ring-teal-500">
                            <option value="ROUTINE">ROUTINE (Reguler / Rawat Jalan)</option>
                            <option value="URGENT">URGENT (Perlu Penanganan Cepat)</option>
                            <option value="STAT">STAT (CITO Emergensi IGD)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Pemeriksaan Radiologi <span class="text-rose-500">*</span></label>
                    <select name="exam_type" required class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 focus:ring-1 focus:ring-teal-500">
                        <option value="Rontgen Thorax PA / AP">Rontgen Thorax PA / AP (Rp 150.000)</option>
                        <option value="Rontgen Ekstremitas (Tulang/Sendi)">Rontgen Ekstremitas Tulang / Sendi (Rp 175.000)</option>
                        <option value="Rontgen Abdomen 3 Posisi">Rontgen Abdomen 3 Posisi (Rp 220.000)</option>
                        <option value="CT-Scan Kepala Non-Kontras">CT-Scan Kepala Non-Kontras (Rp 950.000)</option>
                        <option value="CT-Scan Abdomen dengan Kontras">CT-Scan Abdomen dengan Kontras (Rp 1.450.000)</option>
                        <option value="USG Abdomen Upper / Lower">USG Abdomen Upper / Lower (Rp 280.000)</option>
                        <option value="USG Doppler Vaskular">USG Doppler Vaskular (Rp 450.000)</option>
                        <option value="MRI Brain / Lumbal">MRI Brain / Lumbal (Rp 2.100.000)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Indikasi Klinis / Diagnosa Kerja <span class="text-rose-500">*</span></label>
                    <textarea name="clinical_indication" rows="3" required placeholder="Contoh: Batuk produktif > 2 minggu, evaluasi infiltrat paru susp. KP / TB paru aktif" class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 focus:ring-1 focus:ring-teal-500"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="newOrderModal = false" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition shadow-xs">
                        Kirim Order ke Radiologi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
