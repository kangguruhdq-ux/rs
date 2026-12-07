@extends('layouts.public')

@section('title', $doctor->full_name . ' - ' . $doctor->specialization . ' - ' . \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL'))

@section('content')
<!-- Breadcrumbs -->
<div class="bg-slate-900 border-b border-slate-800 py-3 text-xs text-slate-400">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-teal-400 transition">Beranda</a>
        <svg class="w-3.5 h-3.5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('doctors.index') }}" class="hover:text-teal-400 transition">Dokter Spesialis</a>
        <svg class="w-3.5 h-3.5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-teal-300 font-medium truncate">{{ $doctor->full_name }}</span>
    </div>
</div>

<div class="py-10 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Doctor Profile Main Header Card -->
        <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-xs mb-8 overflow-hidden relative">
            <div class="flex flex-col md:flex-row gap-6 md:gap-8 items-start">
                
                <!-- Doctor Photo -->
                <div class="w-full sm:w-56 md:w-64 h-72 rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 shadow-sm shrink-0 relative group">
                    <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->full_name }}" class="w-full h-full object-cover object-top">
                    <span class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-teal-600/90 backdrop-blur-xs text-white shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Aktif Melayani
                    </span>
                </div>

                <!-- Doctor Key Information -->
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-teal-50 text-teal-800 border border-teal-200">
                            {{ $doctor->clinic->name ?? 'Poliklinik' }}
                        </span>
                        <span class="text-xs font-mono text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">
                            SIP: {{ $doctor->license_number ?? '-' }}
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-2">
                        {{ $doctor->full_name }}
                    </h1>
                    <p class="text-base font-semibold text-teal-700 mb-4">
                        {{ $doctor->specialization }}
                    </p>

                    <!-- Profile Highlights Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-4 border-y border-slate-100 mb-5 text-xs text-slate-700">
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-0.5">Poliklinik / Spesialis</div>
                            <div class="font-bold text-slate-900 text-sm">{{ $doctor->clinic->name ?? 'Poliklinik Umum' }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-0.5">Pendidikan & Gelar</div>
                            <div class="font-bold text-slate-900 text-sm">{{ $doctor->education ?: 'Spesialis Kedokteran Terkait' }}</div>
                        </div>
                    </div>

                    <!-- Motto / Quote Dokter -->
                    @if($doctor->motto)
                        <div class="bg-amber-50/70 border-l-4 border-amber-500 p-4 rounded-r-xl mb-6">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-amber-800/80 mb-1">Motto Praktik Dokter</div>
                            <p class="text-sm italic font-medium text-amber-950">
                                &ldquo;{{ $doctor->motto }}&rdquo;
                            </p>
                        </div>
                    @else
                        <div class="bg-slate-50 border-l-4 border-teal-600 p-3.5 rounded-r-xl mb-6 text-xs text-slate-600">
                            <span class="font-bold text-slate-800">Komitmen Layanan:</span> Memberikan pelayanan medis profesional, ramah, dan berfokus pada keselamatan serta kenyamanan pasien.
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('patient.appointments.create', ['doctor_id' => $doctor->id, 'clinic_id' => $doctor->clinic_id]) }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-md transition transform hover:-translate-y-0.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Daftar Antrean Sekarang &rarr;
                        </a>
                        <a href="#jadwal-dokter" class="inline-flex items-center gap-1.5 px-4 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                            <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Lihat Jadwal Mingguan
                        </a>
                    </div>

                </div>
            </div>
        </div>

        <!-- Weekly Schedule Table Card (Format Spesifik Permintaan) -->
        <div id="jadwal-dokter" class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-xs mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 mb-6 gap-2">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">
                        Jadwal Dokter
                    </h2>
                    <p class="text-xs font-bold text-teal-700 uppercase tracking-wider mt-0.5">
                        Klinik {{ strtoupper($doctor->clinic->name ?? 'UMUM') }}
                    </p>
                </div>
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                    <svg class="w-3.5 h-3.5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Terhubung Langsung ke Antrean Poli
                </span>
            </div>

            @php
                $matrix = $doctor->weekly_schedule_matrix;
                $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            @endphp

            <!-- Table Schedule (Senin - Minggu + Keterangan) -->
            <div class="overflow-x-auto rounded-2xl border border-slate-200">
                <table class="w-full text-center text-xs">
                    <thead class="bg-slate-900 text-white font-bold text-[11px] uppercase tracking-wider">
                        <tr>
                            @foreach($days as $day)
                                <th class="px-3.5 py-3.5 border-r border-slate-800 last:border-r-0">{{ $day }}</th>
                            @endforeach
                            <th class="px-5 py-3.5 text-left min-w-[220px]">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            @foreach($days as $day)
                                @php
                                    $timeVal = $matrix[$day] ?? '-';
                                    $isAvailable = $timeVal !== '-';
                                @endphp
                                <td class="px-3 py-4 font-mono font-bold border-r border-slate-100 last:border-r-0 whitespace-nowrap {{ $isAvailable ? 'text-teal-700 bg-teal-50/40' : 'text-slate-400' }}">
                                    {{ $timeVal }}
                                </td>
                            @endforeach
                            <td class="px-5 py-4 text-left text-slate-600 text-xs leading-relaxed bg-slate-50/40">
                                {{ $doctor->effective_schedule_note }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Important Note Banner -->
            <div class="mt-4 p-4 rounded-2xl bg-amber-50/80 border border-amber-200 flex items-start gap-3 text-xs text-amber-900">
                <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="leading-relaxed">
                    <span class="font-bold">Keterangan:</span> {{ $doctor->effective_schedule_note }}
                    <span class="block text-[11px] text-amber-700 mt-1">
                        Pendaftaran janji temu online dapat dilakukan hingga 1 jam sebelum jam operasional poliklinik dimulai.
                    </span>
                </div>
            </div>

            <!-- Bottom Booking CTA inside Table Card -->
            <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-xs text-slate-500 text-center sm:text-left">
                    Ingin konsultasi dengan <strong class="text-slate-800">{{ $doctor->full_name }}</strong>? Ambil nomor antrean sekarang secara online.
                </div>
                <a href="{{ route('patient.appointments.create', ['doctor_id' => $doctor->id, 'clinic_id' => $doctor->clinic_id]) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs shadow-xs transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Daftar Antrean Pasien
                </a>
            </div>
        </div>

        <!-- Doctor Biography & Education Details -->
        @if($doctor->biography)
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-xs mb-8">
                <h3 class="text-lg font-bold text-slate-900 mb-3">Biografi & Pengalaman Medis</h3>
                <div class="text-sm text-slate-600 leading-relaxed space-y-3 prose max-w-none">
                    {!! nl2br(e($doctor->biography)) !!}
                </div>
            </div>
        @endif

        <!-- Other Doctors in Same Clinic -->
        @if($otherDoctors->isNotEmpty())
            <div class="mt-12">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-slate-900">
                        Dokter Lain di {{ $doctor->clinic->name ?? 'Poliklinik' }}
                    </h3>
                    <a href="{{ route('doctors.index', ['clinic_id' => $doctor->clinic_id]) }}" class="text-xs font-bold text-teal-600 hover:text-teal-700">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($otherDoctors as $other)
                        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs hover:shadow-xs transition flex items-center gap-4">
                            <div class="w-14 h-14 rounded-xl overflow-hidden bg-slate-100 shrink-0 border border-slate-200">
                                <img src="{{ $other->photo_url }}" alt="{{ $other->full_name }}" class="w-full h-full object-cover object-top">
                            </div>
                            <div class="min-w-0 flex-1">
                                <h4 class="text-sm font-bold text-slate-900 truncate" title="{{ $other->full_name }}">
                                    {{ $other->full_name }}
                                </h4>
                                <p class="text-xs text-teal-600 font-semibold truncate">{{ $other->specialization }}</p>
                                <a href="{{ route('doctors.show', $other) }}" class="inline-block mt-2 text-xs font-bold text-slate-700 hover:text-teal-700">
                                    Lihat Detail &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
