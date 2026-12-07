@extends('layouts.portal')

@section('title', 'Garis Waktu Perawatan Pasien')
@section('page-title', 'Garis Waktu Perawatan (Patient Care Timeline)')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900">Garis Waktu Perawatan Medis Anda</h2>
            <p class="text-xs text-slate-500 mt-1">Rekap kronologis terpadu seluruh admisi, tindakan operasi, kunjungan dokter, resep, dan hasil pemeriksaan.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('patient.timeline.index', ['order' => request('order') === 'asc' ? 'desc' : 'asc', 'type' => request('type')]) }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                Urutkan: {{ request('order') === 'asc' ? 'Terlama &rarr; Terbaru' : 'Terbaru &rarr; Terlama' }}
            </a>
        </div>
    </div>

    <!-- Category Filters -->
    <div class="flex flex-wrap gap-2 text-xs">
        <a href="{{ route('patient.timeline.index', ['order' => request('order')]) }}" class="px-3.5 py-1.5 rounded-xl font-semibold border transition {{ !request('type') || request('type') === 'ALL' ? 'bg-teal-600 text-white border-teal-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Semua Riwayat ({{ $timeline->count() }})
        </a>
        <a href="{{ route('patient.timeline.index', ['type' => 'ADMISSION', 'order' => request('order')]) }}" class="px-3 py-1.5 rounded-xl font-semibold border transition {{ request('type') === 'ADMISSION' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Rawat Inap
        </a>
        <a href="{{ route('patient.timeline.index', ['type' => 'SURGERY', 'order' => request('order')]) }}" class="px-3 py-1.5 rounded-xl font-semibold border transition {{ request('type') === 'SURGERY' ? 'bg-purple-600 text-white border-purple-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Operasi & Bedah
        </a>
        <a href="{{ route('patient.timeline.index', ['type' => 'OUTPATIENT', 'order' => request('order')]) }}" class="px-3 py-1.5 rounded-xl font-semibold border transition {{ request('type') === 'OUTPATIENT' ? 'bg-sky-600 text-white border-sky-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Poliklinik
        </a>
        <a href="{{ route('patient.timeline.index', ['type' => 'PRESCRIPTION', 'order' => request('order')]) }}" class="px-3 py-1.5 rounded-xl font-semibold border transition {{ request('type') === 'PRESCRIPTION' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Resep Obat
        </a>
        <a href="{{ route('patient.timeline.index', ['type' => 'LABORATORY', 'order' => request('order')]) }}" class="px-3 py-1.5 rounded-xl font-semibold border transition {{ request('type') === 'LABORATORY' ? 'bg-orange-600 text-white border-orange-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Laboratorium
        </a>
        <a href="{{ route('patient.timeline.index', ['type' => 'RADIOLOGY', 'order' => request('order')]) }}" class="px-3 py-1.5 rounded-xl font-semibold border transition {{ request('type') === 'RADIOLOGY' ? 'bg-cyan-600 text-white border-cyan-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Radiologi
        </a>
    </div>

    <!-- Timeline Stream -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <div class="relative border-l-2 border-slate-200 ml-4 space-y-6">
            @forelse($timeline as $event)
                <div class="relative pl-6">
                    <!-- Dot -->
                    <div class="absolute -left-2.5 top-1 w-5 h-5 rounded-full bg-white border-2 border-teal-600 flex items-center justify-center">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-600"></span>
                    </div>

                    <div class="bg-slate-50/70 hover:bg-slate-50 border border-slate-200/80 rounded-xl p-4 transition text-xs space-y-1.5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-{{ $event['badge_color'] }}-100 text-{{ $event['badge_color'] }}-800">
                                    {{ $event['category'] }}
                                </span>
                                <h4 class="font-bold text-slate-900 text-sm">{{ $event['title'] }}</h4>
                            </div>
                            <span class="font-mono text-slate-400 text-[11px]">
                                {{ $event['timestamp']->format('d M Y - H:i') }} WIB
                            </span>
                        </div>

                        <p class="text-slate-600 text-xs leading-relaxed">
                            {{ $event['description'] }}
                        </p>

                        @if(!empty($event['metadata']))
                            <div class="flex flex-wrap gap-2 pt-1 border-t border-slate-200/40 text-[11px] text-slate-500">
                                @foreach($event['metadata'] as $k => $v)
                                    @if($v)
                                        <span>&bull; {{ ucfirst(str_replace('_', ' ', $k)) }}: <b class="text-slate-700">{{ $v }}</b></span>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-xs text-slate-400">
                    Tidak ada catatan riwayat perawatan untuk kategori ini.
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
