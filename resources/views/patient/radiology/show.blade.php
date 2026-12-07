@extends('layouts.portal')

@section('title', 'Hasil Radiologi - ' . $order->order_number)
@section('page_title', 'Hasil Pemeriksaan Radiologi')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <div class="flex items-center justify-between">
        <a href="{{ route('patient.radiology.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-teal-700">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Radiologi
        </a>

        @if($order->result && $order->result->file_path)
            <a href="{{ route('patient.radiology.download', $order) }}" class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition shadow-xs">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Unduh Berkas Citra
            </a>
        @endif
    </div>

    {{-- Order Summary Header --}}
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-2xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Nomor Registrasi Radiologi</div>
                <div class="text-xl font-black font-mono text-slate-900 mt-0.5">{{ $order->order_number }}</div>
            </div>
            <div>
                @if($order->status === 'COMPLETED')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        HASIL RESMI TERVERIFIKASI
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                        {{ $order->status === 'CANCELLED' ? 'DIBATALKAN' : 'DALAM PROSES' }}
                    </span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
                <div class="text-slate-400">Jenis Pemeriksaan:</div>
                <div class="font-bold text-slate-900 mt-0.5">{{ $order->exam_type }}</div>
            </div>
            <div>
                <div class="text-slate-400">Dokter Perujuk:</div>
                <div class="font-bold text-slate-900 mt-0.5">{{ $order->doctor?->full_name ?? 'Dokter Pemeriksa' }}</div>
            </div>
            <div class="sm:col-span-2">
                <div class="text-slate-400">Indikasi Klinis:</div>
                <div class="text-slate-700 bg-slate-50 p-2.5 rounded-xl border border-slate-200 mt-1 whitespace-pre-line">{{ $order->clinical_indication }}</div>
            </div>
        </div>
    </div>

    {{-- Result Card --}}
    @if($order->result && $order->result->is_verified)
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-2xs space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Ekspertise & Interpretasi Hasil</h3>
                <div class="text-xs text-slate-500 font-medium">
                    Dokter Radiolog: <span class="font-bold text-slate-800">{{ $order->result->radiologist_name }}</span>
                </div>
            </div>

            <div>
                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Temuan Radiologis (Findings)</div>
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-xs font-mono text-slate-800 leading-relaxed whitespace-pre-line">
                    {{ $order->result->findings }}
                </div>
            </div>

            <div>
                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Kesan / Kesimpulan (Impression)</div>
                <div class="bg-teal-50/60 p-4 rounded-xl border border-teal-200 text-xs font-mono text-teal-950 font-bold leading-relaxed whitespace-pre-line">
                    {{ $order->result->impression }}
                </div>
            </div>

            @if($order->result->file_path)
                <div class="pt-2">
                    <div class="flex items-center justify-between bg-slate-50 p-3 rounded-xl border border-slate-200">
                        <div class="flex items-center gap-3 truncate">
                            <div class="w-8 h-8 rounded-lg bg-teal-600 text-white flex items-center justify-center font-bold text-xs shrink-0">
                                RAD
                            </div>
                            <div class="truncate">
                                <div class="text-xs font-bold text-slate-800 truncate">Berkas Citra Radiologi (Hasil Pemindaian)</div>
                                <div class="text-[10px] text-slate-400 font-mono">Tersedia untuk diunduh</div>
                            </div>
                        </div>
                        <a href="{{ route('patient.radiology.download', $order) }}" class="px-3 py-1.5 bg-teal-600 hover:bg-teal-700 text-white rounded-lg text-xs font-bold transition">
                            Unduh File
                        </a>
                    </div>
                </div>
            @endif
        </div>
    @else
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 text-center space-y-2">
            <svg class="w-10 h-10 text-amber-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="text-sm font-bold text-amber-900">Hasil Radiologi Sedang Diproses</div>
            <div class="text-xs text-amber-700 max-w-md mx-auto">
                Pemeriksaan Anda sedang dilakukan pemindaian dan penulisan laporan ekspertise oleh dokter spesialis radiologi. Hasil akan muncul di halaman ini setelah diverifikasi.
            </div>
        </div>
    @endif
</div>
@endsection
