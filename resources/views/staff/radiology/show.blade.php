@extends('layouts.portal')

@section('title', 'Alur Radiologi - ' . $order->order_number)
@section('page_title', 'Detail Permintaan Radiologi')

@section('content')
<div class="space-y-6" x-data="{ amendModal: false, cancelModal: false, scheduleModal: false }">
    {{-- Header Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('staff.radiology.index') }}" class="p-1 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h2 class="text-xl font-black text-slate-900 font-mono tracking-tight">{{ $order->order_number }}</h2>
                @if($order->priority === 'STAT')
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200 animate-pulse">STAT CITO</span>
                @elseif($order->priority === 'URGENT')
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">URGENT</span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600">ROUTINE</span>
                @endif
            </div>
            <div class="text-xs text-slate-500 mt-1 pl-7">
                Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} WIB &bull; Perujuk: <span class="font-semibold text-slate-700">{{ $order->doctor?->full_name ?? 'Dokter Jaga' }}</span>
            </div>
        </div>

        <div class="flex items-center gap-2">
            @if($order->result && $order->result->file_path)
                <a href="{{ route('staff.radiology.download', $order) }}" class="inline-flex items-center gap-2 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
                    <svg class="w-4 h-4 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Unduh Berkas Citra
                </a>
            @endif

            @if($order->status !== 'COMPLETED' && $order->status !== 'CANCELLED')
                <button @click="cancelModal = true" type="button" class="px-3 py-2 text-rose-600 hover:bg-rose-50 border border-rose-200 rounded-xl text-xs font-bold transition">
                    Batalkan Order
                </button>
            @endif
        </div>
    </div>

    {{-- Lifecycle Stage Tracker --}}
    @php
        $statuses = ['ORDERED', 'SCHEDULED', 'CHECKED_IN', 'IN_PROGRESS', 'RESULT_PENDING', 'COMPLETED'];
        $statusLabels = [
            'ORDERED' => 'Order Masuk',
            'SCHEDULED' => 'Dijadwalkan',
            'CHECKED_IN' => 'Check-In Loket',
            'IN_PROGRESS' => 'Pemeriksaan Scan',
            'RESULT_PENDING' => 'Ekspertise Siap',
            'COMPLETED' => 'Selesai & Sah',
        ];
        $currentIndex = array_search($order->status, $statuses);
        if ($order->status === 'CANCELLED') {
            $currentIndex = -1;
        }
    @endphp

    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs">
        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-3">Status Alur Pemeriksaan Radiologi</div>
        @if($order->status === 'CANCELLED')
            <div class="bg-rose-50 border border-rose-200 rounded-xl p-4 text-rose-800 text-xs flex items-center gap-2">
                <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <div>
                    <span class="font-bold">Order telah Dibatalkan.</span>
                    Tagihan radiologi telah dihapus dari invoice aktif pasien.
                </div>
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-2">
                @foreach($statuses as $idx => $st)
                    @php
                        $isActive = $idx === $currentIndex;
                        $isPassed = $currentIndex !== false && $idx < $currentIndex;
                    @endphp
                    <div class="p-3 rounded-xl border {{ $isActive ? 'bg-teal-50 border-teal-500 shadow-2xs' : ($isPassed ? 'bg-slate-50 border-slate-200 text-slate-500' : 'bg-white border-dashed border-slate-200 text-slate-300') }}">
                        <div class="flex items-center gap-1.5">
                            <span class="w-4 h-4 rounded-full flex items-center justify-center text-[10px] font-bold {{ $isActive ? 'bg-teal-600 text-white' : ($isPassed ? 'bg-slate-400 text-white' : 'bg-slate-200 text-slate-500') }}">
                                {{ $idx + 1 }}
                            </span>
                            <span class="text-[11px] font-bold {{ $isActive ? 'text-teal-900' : ($isPassed ? 'text-slate-700' : 'text-slate-400') }}">
                                {{ $statusLabels[$st] }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Amended Alert Banner --}}
    @if($order->result && $order->result->is_amended)
        <div class="bg-amber-50 border border-amber-300 rounded-2xl p-4 text-amber-900 shadow-2xs">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-amber-600 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div class="space-y-1">
                    <div class="text-xs font-bold">Catatan Amandemen / Koreksi Hasil Radiologi</div>
                    <div class="text-xs text-amber-800">
                        <span class="font-semibold">Alasan Koreksi:</span> {{ $order->result->amendment_reason }}
                    </div>
                    <div class="text-[11px] text-amber-700">
                        Diverifikasi ulang oleh <span class="font-semibold">{{ $order->result->verifier?->name ?? 'Dokter Radiolog' }}</span> pada {{ $order->result->verified_at?->format('d M Y, H:i') }} WIB.
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left: Patient & Clinical Info --}}
        <div class="space-y-6">
            {{-- Patient Card --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs space-y-3">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Identitas Pasien</h3>
                <div>
                    <div class="text-base font-bold text-slate-900">{{ $order->patient->full_name }}</div>
                    <div class="text-xs font-mono text-teal-700 font-semibold mt-0.5">RM: {{ $order->patient->patient_number }}</div>
                </div>
                <div class="text-xs space-y-1 text-slate-600 border-t border-slate-100 pt-2">
                    <div><span class="text-slate-400">NIK:</span> {{ $order->patient->nik }}</div>
                    <div><span class="text-slate-400">Tgl Lahir / Usia:</span> {{ $order->patient->date_of_birth ? \Carbon\Carbon::parse($order->patient->date_of_birth)->format('d/m/Y') . ' (' . \Carbon\Carbon::parse($order->patient->date_of_birth)->age . ' thn)' : '-' }}</div>
                    <div><span class="text-slate-400">Jenis Kelamin:</span> {{ $order->patient->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                    <div><span class="text-slate-400">Golongan Darah:</span> {{ $order->patient->blood_type ?? '-' }}</div>
                    <div><span class="text-slate-400">Telepon / WA:</span> {{ $order->patient->phone ?? '-' }}</div>
                </div>
            </div>

            {{-- Clinical Indication Card --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs space-y-3">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pemeriksaan & Indikasi</h3>
                <div>
                    <div class="text-xs text-slate-400">Jenis Pemeriksaan:</div>
                    <div class="text-sm font-bold text-slate-900 mt-0.5">{{ $order->exam_type }}</div>
                </div>
                <div class="border-t border-slate-100 pt-2">
                    <div class="text-xs text-slate-400">Indikasi Klinis / Diagnosis Kerja:</div>
                    <div class="text-xs text-slate-700 bg-slate-50 p-2.5 rounded-xl border border-slate-200 mt-1 whitespace-pre-line leading-relaxed">
                        {{ $order->clinical_indication }}
                    </div>
                </div>
                @if($order->scheduled_at)
                    <div class="border-t border-slate-100 pt-2">
                        <div class="text-xs text-slate-400">Waktu Dijadwalkan:</div>
                        <div class="text-xs font-bold text-purple-700 mt-0.5">
                            {{ $order->scheduled_at->format('d M Y, H:i') }} WIB
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Right: Lifecycle Action & Result Area --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- STAGE 1: ORDERED or SCHEDULED Actions --}}
            @if($order->status === 'ORDERED' || $order->status === 'SCHEDULED')
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-2xs space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Penerimaan & Check-In Pasien</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Pasien dapat dijadwalkan untuk waktu tertentu atau langsung di-check-in di loket radiologi.</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        {{-- Direct Check In --}}
                        <form method="POST" action="{{ route('staff.radiology.check-in', $order) }}">
                            @csrf
                            <button type="submit" class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Check-In Pasien Sekarang
                            </button>
                        </form>

                        {{-- Schedule --}}
                        <button @click="scheduleModal = true" type="button" class="px-4 py-2.5 bg-purple-50 hover:bg-purple-100 text-purple-700 border border-purple-200 rounded-xl text-xs font-bold transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ $order->scheduled_at ? 'Ubah Jadwal Pemeriksaan' : 'Jadwalkan Waktu Pemeriksaan' }}
                        </button>
                    </div>
                </div>
            @endif

            {{-- STAGE 2: CHECKED_IN Actions --}}
            @if($order->status === 'CHECKED_IN')
                <div class="bg-cyan-50 border border-cyan-200 p-6 rounded-2xl shadow-2xs space-y-4">
                    <div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-cyan-200 text-cyan-800">PASIEN DI LOKET RADIOLOGI</span>
                        <h3 class="text-sm font-bold text-cyan-950 mt-1">Siap Masuk Ruang Pemindaian (Scan / X-Ray)</h3>
                        <p class="text-xs text-cyan-800 mt-0.5">Pasien telah check-in. Tekan tombol di bawah saat pasien masuk ke ruang pemeriksaan rontgen/CT-Scan.</p>
                    </div>

                    <form method="POST" action="{{ route('staff.radiology.start-exam', $order) }}">
                        @csrf
                        <button type="submit" class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            </svg>
                            Mulai Pemeriksaan (In Progress)
                        </button>
                    </form>
                </div>
            @endif

            {{-- STAGE 3: IN_PROGRESS / RESULT_PENDING: Input Result Ekspertise Form --}}
            @if(in_array($order->status, ['IN_PROGRESS', 'RESULT_PENDING']))
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-2xs space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Form Ekspertise & Interpretasi Radiologi</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Catat temuan radiologis, kesimpulan klinis, dan unggah lampiran citra (DICOM / JPG / PDF).</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('staff.radiology.submit-result', $order) }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Dokter Radiolog / Radiografer Pemeriksa</label>
                            <input type="text" name="radiologist_name" value="{{ old('radiologist_name', $order->result?->radiologist_name ?? auth()->user()->name) }}" class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 focus:ring-1 focus:ring-teal-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Temuan Radiologis (Findings) <span class="text-rose-500">*</span></label>
                            <textarea name="findings" rows="5" required placeholder="Contoh: Cor: bentuk dan ukuran dalam batas normal (CTR < 50%). Pulmo: corakan bronkovaskular dalam batas normal, tidak tampak infiltrat maupun nodul aktif..." class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 font-mono leading-relaxed focus:ring-1 focus:ring-teal-500">{{ old('findings', $order->result?->findings) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kesan / Kesimpulan (Impression) <span class="text-rose-500">*</span></label>
                            <textarea name="impression" rows="3" required placeholder="Contoh: Cor dan pulmo dalam batas normal, tidak tampak gambaran TB paru aktif maupun efusi pleura." class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 font-mono leading-relaxed focus:ring-1 focus:ring-teal-500">{{ old('impression', $order->result?->impression) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Unggah Berkas Citra Hasil (Private Medical Storage)</label>
                            <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf,.dcm" class="w-full text-xs border border-slate-300 rounded-xl file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                            <p class="text-[10px] text-slate-400 mt-1">Format didukung: JPG, PNG, PDF, DICOM (Maksimal 15 MB). Disimpan di storage aman rumah sakit.</p>
                        </div>

                        <div class="flex items-center gap-2 pt-2">
                            <input type="checkbox" name="auto_verify" id="auto_verify" value="1" checked class="rounded text-teal-600 focus:ring-teal-500">
                            <label for="auto_verify" class="text-xs text-slate-700 font-medium">Langsung verifikasi dan sahkan hasil ini (status menjadi Selesai)</label>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                            <button type="submit" class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition shadow-xs">
                                Simpan Hasil Ekspertise
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            {{-- STAGE 4: COMPLETED View Result & Amendment Option --}}
            @if($order->status === 'COMPLETED' && $order->result)
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-2xs space-y-6">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-bold text-slate-900">Hasil Ekspertise Radiologi Resmi</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 flex items-center gap-1">
                                    <svg class="w-3 h-3 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    TERVERIFIKASI
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Diinterpretasi oleh <span class="font-semibold text-slate-700">{{ $order->result->radiologist_name }}</span> &bull; Diverifikasi {{ $order->result->verified_at?->format('d M Y, H:i') }} WIB
                            </p>
                        </div>

                        <button @click="amendModal = true" type="button" class="px-3.5 py-2 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Koreksi / Amandemen Hasil
                        </button>
                    </div>

                    {{-- Result Details --}}
                    <div class="space-y-4">
                        <div>
                            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Temuan Radiologis (Findings)</div>
                            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-xs font-mono text-slate-800 leading-relaxed whitespace-pre-line">
                                {{ $order->result->findings }}
                            </div>
                        </div>

                        <div>
                            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Kesan / Kesimpulan (Impression)</div>
                            <div class="bg-teal-50/50 p-4 rounded-xl border border-teal-200 text-xs font-mono text-teal-950 leading-relaxed font-bold whitespace-pre-line">
                                {{ $order->result->impression }}
                            </div>
                        </div>

                        @if($order->result->file_path)
                            <div class="pt-2">
                                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Berkas Citra Radiologi</div>
                                <div class="flex items-center gap-3 bg-slate-50 p-3 rounded-xl border border-slate-200">
                                    <div class="w-10 h-10 rounded-lg bg-teal-600 text-white flex items-center justify-center font-bold text-xs shrink-0">
                                        RAD
                                    </div>
                                    <div class="flex-1 truncate">
                                        <div class="text-xs font-bold text-slate-900 truncate">Berkas Hasil Pemindaian Radiologi</div>
                                        <div class="text-[10px] text-slate-500 font-mono">Tersimpan di Private Medical Storage</div>
                                    </div>
                                    <a href="{{ route('staff.radiology.download', $order) }}" class="px-3 py-1.5 bg-teal-600 hover:bg-teal-700 text-white rounded-lg text-xs font-bold transition">
                                        Unduh
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Schedule Modal --}}
    <div x-show="scheduleModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto p-4 flex items-center justify-center">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="scheduleModal = false"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 border border-slate-200">
            <h3 class="text-sm font-bold text-slate-900">Jadwalkan Waktu Pemeriksaan Radiologi</h3>
            <p class="text-xs text-slate-500 mt-1">Pilih tanggal dan jam rencana pelaksanaan pemindaian pasien.</p>
            <form method="POST" action="{{ route('staff.radiology.schedule', $order) }}" class="space-y-4 mt-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal & Jam Rencana Scan</label>
                    <input type="datetime-local" name="scheduled_at" required value="{{ $order->scheduled_at ? $order->scheduled_at->format('Y-m-d\TH:i') : now()->addHour()->format('Y-m-d\TH:i') }}" class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 focus:ring-1 focus:ring-teal-500">
                </div>
                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="scheduleModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 rounded-xl transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold rounded-xl transition">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Amend Modal --}}
    @if($order->result)
        <div x-show="amendModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto p-4 flex items-center justify-center">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="amendModal = false"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl max-w-2xl w-full p-6 border border-slate-200 overflow-hidden">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Koreksi / Amandemen Hasil Ekspertise</h3>
                        <p class="text-xs text-slate-500">Setiap koreksi akan dicatat pada jejak audit sistem sesuai standar akreditasi rekam medis.</p>
                    </div>
                    <button @click="amendModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('staff.radiology.amend', $order) }}" enctype="multipart/form-data" class="space-y-4 mt-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-rose-700 mb-1">Alasan Amandemen / Koreksi Medis <span class="text-rose-500">*</span></label>
                        <input type="text" name="amendment_reason" required placeholder="Contoh: Koreksi interpretasi CTR setelah perbandingan dengan foto serial sebelumnya..." class="w-full text-xs border border-rose-300 rounded-xl px-3 py-2 focus:ring-1 focus:ring-rose-500 bg-rose-50/30">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Temuan Baru (Findings) <span class="text-rose-500">*</span></label>
                        <textarea name="findings" rows="4" required class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 font-mono leading-relaxed focus:ring-1 focus:ring-teal-500">{{ $order->result->findings }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kesan Baru (Impression) <span class="text-rose-500">*</span></label>
                        <textarea name="impression" rows="3" required class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 font-mono leading-relaxed focus:ring-1 focus:ring-teal-500">{{ $order->result->impression }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Berkas Citra (Opsional)</label>
                        <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf,.dcm" class="w-full text-xs border border-slate-300 rounded-xl file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="amendModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 rounded-xl transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl transition">Simpan Amandemen</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Cancel Modal --}}
    <div x-show="cancelModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto p-4 flex items-center justify-center">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="cancelModal = false"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 border border-slate-200">
            <h3 class="text-sm font-bold text-rose-700">Batalkan Order Radiologi</h3>
            <p class="text-xs text-slate-500 mt-1">Order yang dibatalkan akan menghapus item tagihan dari invoice aktif pasien.</p>
            <form method="POST" action="{{ route('staff.radiology.cancel', $order) }}" class="space-y-4 mt-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alasan Pembatalan <span class="text-rose-500">*</span></label>
                    <textarea name="cancel_reason" rows="3" required placeholder="Contoh: Pasien menolak tindakan / kondisi medis tidak memungkinkan" class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 focus:ring-1 focus:ring-rose-500"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="cancelModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 rounded-xl transition">Tutup</button>
                    <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition">Konfirmasi Batalkan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
