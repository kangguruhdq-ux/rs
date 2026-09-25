@extends('layouts.portal')

@section('title', 'Rekam Induk Pasien - ' . $patient->full_name)
@section('page-title', 'Detail Rekam Induk Pasien')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.patients.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Master Pasien
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.patients.edit', $patient) }}" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs transition-colors shadow-xs">
                Edit Biodata Pasien
            </a>
            <form method="POST" action="{{ route('admin.patients.destroy', $patient) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pasien {{ $patient->full_name }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 rounded-xl bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 font-bold text-xs transition-colors">
                    Hapus Pasien
                </button>
            </form>
        </div>
    </div>

    <!-- Master Header Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-100 gap-4">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-teal-50 border border-teal-100 text-teal-700 flex items-center justify-center font-bold text-2xl shrink-0">
                    {{ mb_substr($patient->full_name, 0, 2) }}
                </div>
                <div>
                    <span class="text-xs font-mono font-bold text-teal-700 bg-teal-50 border border-teal-200 px-2.5 py-0.5 rounded inline-block mb-1">
                        {{ $patient->medical_record_number }}
                    </span>
                    <h2 class="text-2xl font-bold text-slate-900">{{ $patient->full_name }}</h2>
                    <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mt-1">
                        <span>NIK: <strong class="font-mono text-slate-800">{{ $patient->nik }}</strong></span>
                        <span>&bull;</span>
                        <span>Lahir: <strong class="text-slate-800">{{ \Carbon\Carbon::parse($patient->date_of_birth)->isoFormat('D MMMM Y') }} ({{ \Carbon\Carbon::parse($patient->date_of_birth)->age }} th)</strong></span>
                        <span>&bull;</span>
                        <span>Gol. Darah: <strong class="text-slate-800">{{ $patient->blood_type ?? '-' }}</strong></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-6 grid grid-cols-1 sm:grid-cols-3 gap-6 text-xs">
            <div>
                <span class="text-slate-400 uppercase font-bold block mb-1">Kontak Pribadi</span>
                <p class="font-semibold text-slate-800">{{ $patient->phone }}</p>
                <p class="text-slate-500">{{ $patient->user->email ?? '-' }}</p>
            </div>

            <div>
                <span class="text-slate-400 uppercase font-bold block mb-1">Kontak Darurat</span>
                <p class="font-semibold text-slate-800">{{ $patient->emergency_contact_name ?? '-' }} ({{ $patient->emergency_contact_relation ?? 'Keluarga' }})</p>
                <p class="text-slate-500 font-mono">{{ $patient->emergency_contact_phone ?? '-' }}</p>
            </div>

            <div>
                <span class="text-slate-400 uppercase font-bold block mb-1">Alamat Domisili</span>
                <p class="text-slate-700 leading-relaxed">{{ $patient->address }}</p>
            </div>

            @if($patient->allergy_notes)
                <div class="sm:col-span-3 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800">
                    <strong>Peringatan Alergi:</strong> {{ $patient->allergy_notes }}
                </div>
            @endif
        </div>
    </div>

    <!-- Riwayat Kunjungan & Janji Temu -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900">Riwayat Janji Temu & Konsultasi</h3>
        @if($patient->appointments->isNotEmpty())
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($patient->appointments as $app)
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <span class="font-mono font-bold text-slate-800">#{{ $app->booking_code }}</span> &bull;
                            <span class="font-semibold text-slate-900">{{ $app->clinic->name }}</span> ({{ $app->doctor->full_name }})
                            <div class="text-slate-400 mt-0.5">{{ \Carbon\Carbon::parse($app->appointment_date)->format('d/m/Y') }} - {{ substr($app->appointment_time, 0, 5) }} WIB</div>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full font-semibold bg-slate-100 text-slate-700">
                            {{ $app->status_label }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-slate-400 italic">Belum ada riwayat janji temu.</p>
        @endif
    </div>

    <!-- Riwayat Tagihan -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900">Riwayat Tagihan & Pembayaran</h3>
        @if($patient->invoices->isNotEmpty())
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($patient->invoices as $inv)
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <span class="font-mono font-bold text-slate-800">{{ $inv->invoice_number }}</span>
                            <span class="text-slate-400 block">{{ \Carbon\Carbon::parse($inv->issue_date)->format('d/m/Y') }}</span>
                        </div>
                        <div class="text-right">
                            <span class="font-mono font-bold text-slate-900 block">Rp {{ number_format($inv->total_amount, 0, ',', '.') }}</span>
                            <span class="text-[10px] font-bold uppercase {{ $inv->status === 'PAID' ? 'text-emerald-600' : 'text-amber-600' }}">{{ $inv->status }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-slate-400 italic">Belum ada tagihan.</p>
        @endif
    </div>
</div>
@endsection
