@extends('layouts.portal')

@section('title', 'Pemeriksaan Lab #' . $order->order_number)
@section('page-title', 'Detail Analisis Laboratorium')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('staff.laboratory.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Order Lab
        </a>
    </div>

    <!-- Header Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-100 gap-4">
            <div>
                <span class="text-xs font-mono font-bold text-teal-700 bg-teal-50 border border-teal-200 px-2.5 py-1 rounded inline-block mb-2">
                    {{ $order->order_number }}
                </span>
                <h2 class="text-2xl font-bold text-slate-900">{{ $order->patient->full_name }}</h2>
                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mt-1">
                    <span>No. RM: <strong class="font-mono text-slate-800">{{ $order->patient->medical_record_number }}</strong></span>
                    <span>&bull;</span>
                    <span>Dokter Pengirim: <strong class="text-slate-800">{{ $order->doctor->full_name }}</strong></span>
                </div>
            </div>

            <div class="sm:text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Status Pemeriksaan</span>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-black uppercase {{ $order->status === 'VERIFIED' ? 'bg-emerald-100 text-emerald-800' : ($order->status === 'SAMPLE_COLLECTED' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800') }}">
                    {{ $order->status }}
                </span>
            </div>
        </div>

        @if($order->clinical_notes)
            <div class="mt-4 p-4 rounded-xl bg-slate-50 border border-slate-100 text-xs text-slate-700">
                <strong>Catatan Klinis Dokter:</strong> {{ $order->clinical_notes }}
            </div>
        @endif
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
            <strong class="font-bold block mb-1">Terjadi kesalahan input:</strong>
            <ul class="list-disc pl-5 space-y-1 text-xs">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Workflow Stage 1: Ambil Sampel -->
    @if($order->status === 'ORDERED')
        <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-xs text-center space-y-4">
            <div class="w-16 h-16 rounded-full bg-teal-50 text-teal-600 flex items-center justify-center mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-900">Menunggu Pengambilan Spesimen / Sampel</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto mt-1">
                    Silakan lakukan flebotomi / pengambilan sampel darah atau urin pasien di ruang sampling laboratorium.
                </p>
            </div>
            <form method="POST" action="{{ route('staff.laboratory.collect-sample', $order) }}">
                @csrf
                <button type="submit" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs">
                    Konfirmasi Sampel Telah Diambil
                </button>
            </form>
        </div>
    @endif

    <!-- Workflow Stage 2: Form Input Hasil Uji (Jika Sampel Sudah Diambil) -->
    @if(in_array($order->status, ['SAMPLE_COLLECTED', 'PROCESSING']) || ($order->status === 'RESULT_READY' && !$order->result?->is_verified))
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-6 flex items-center gap-2">
                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Formulir Penginputan Hasil Analisis Laboratorium
            </h3>

            <form method="POST" action="{{ route('staff.laboratory.submit-result', $order) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="p-3">Parameter Uji</th>
                                <th class="p-3">Hasil Pemeriksaan</th>
                                <th class="p-3">Satuan</th>
                                <th class="p-3">Nilai Rujukan</th>
                                <th class="p-3">Indikator</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($order->items as $idx => $it)
                                <tr>
                                    <td class="p-2 min-w-40 font-bold text-slate-900">
                                        <input type="hidden" name="items[{{ $idx }}][parameter]" value="{{ $it->test_name }}">
                                        {{ $it->test_name }}
                                    </td>
                                    <td class="p-2 w-32">
                                        <input type="text" name="items[{{ $idx }}][result_value]" required placeholder="Cth: 13.5" class="w-full p-2 border border-slate-300 rounded-lg text-xs font-mono outline-hidden focus:ring-2 focus:ring-teal-500">
                                    </td>
                                    <td class="p-2 w-24">
                                        <input type="text" name="items[{{ $idx }}][unit]" placeholder="mg/dL" class="w-full p-2 border border-slate-300 rounded-lg text-xs font-mono outline-hidden focus:ring-2 focus:ring-teal-500">
                                    </td>
                                    <td class="p-2 w-32">
                                        <input type="text" name="items[{{ $idx }}][reference_range]" placeholder="70 - 100" class="w-full p-2 border border-slate-300 rounded-lg text-xs font-mono outline-hidden focus:ring-2 focus:ring-teal-500">
                                    </td>
                                    <td class="p-2 w-28">
                                        <select name="items[{{ $idx }}][abnormal_flag]" required class="w-full p-2 border border-slate-300 rounded-lg text-xs outline-hidden focus:ring-2 focus:ring-teal-500 bg-white">
                                            <option value="NORMAL">NORMAL</option>
                                            <option value="HIGH">HIGH (Tinggi)</option>
                                            <option value="LOW">LOW (Rendah)</option>
                                            <option value="CRITICAL">CRITICAL</option>
                                        </select>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div>
                    <label for="conclusion" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Kesimpulan / Interpretasi Klinis
                    </label>
                    <textarea id="conclusion" name="conclusion" rows="3" placeholder="Tuliskan kesimpulan analisis laboratorium..." class="w-full p-3 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden"></textarea>
                </div>

                <div>
                    <label for="attachment" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Lampiran File Hasil Lab (PDF/Scan Gambar - Maks 5MB)
                    </label>
                    <input type="file" id="attachment" name="attachment" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs">
                        Simpan & Verifikasi Hasil Lab
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Workflow Stage 3: Hasil Telah Terverifikasi -->
    @if($order->status === 'VERIFIED' && $order->result)
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900">Hasil Pemeriksaan Terverifikasi</h3>
                <span class="text-xs font-semibold text-emerald-700 flex items-center gap-1">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Diverifikasi oleh: {{ $order->result->verifiedBy->name ?? 'Analis Lab' }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Parameter</th>
                            <th class="px-6 py-4 text-right">Hasil Analisis</th>
                            <th class="px-6 py-4 text-center">Satuan</th>
                            <th class="px-6 py-4">Nilai Rujukan</th>
                            <th class="px-6 py-4 text-center">Indikator</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($order->result->items as $it)
                            <tr>
                                <td class="px-6 py-4 font-bold text-slate-900">{{ $it->parameter }}</td>
                                <td class="px-6 py-4 text-right font-mono font-bold text-slate-900">{{ $it->result_value }}</td>
                                <td class="px-6 py-4 text-center font-mono text-xs text-slate-500">{{ $it->unit ?? '-' }}</td>
                                <td class="px-6 py-4 font-mono text-xs text-slate-600">{{ $it->reference_range ?? '-' }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-2 py-0.5 rounded text-xs font-bold {{ $it->abnormal_flag === 'NORMAL' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                        {{ $it->abnormal_flag }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($order->result->conclusion)
                <div class="p-6 bg-slate-50 border-t border-slate-100 text-xs">
                    <strong>Kesimpulan:</strong> {{ $order->result->conclusion }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
