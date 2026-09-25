@extends('layouts.portal')

@section('title', 'Ruang Rawat Inap & Keperawatan')
@section('page-title', 'Stasiun Keperawatan & Rawat Inap')

@section('content')
<div class="space-y-6" x-data="{ admitModal: false, dischargeModal: false, activeAdmission: null }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Manajemen Rawat Inap & Keterisian Tempat Tidur (BOR)</h2>
            <p class="text-xs text-slate-500 mt-0.5">Monitoring ketersediaan bed bangsal, penerimaan pasien rawat inap, dan proses pemulangan aman.</p>
        </div>
        <button type="button" @click="admitModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Penerimaan Pasien Rawat Inap (Admit)
        </button>
    </div>

    <!-- Bed Occupancy Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Tempat Tidur (Beds)</span>
            <div class="text-3xl font-black font-mono text-slate-900">{{ $totalBedsCount }}</div>
            <p class="text-xs text-slate-500 mt-1">Kapasitas seluruh bangsal</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Tempat Tidur Terisi (Occupied)</span>
            <div class="text-3xl font-black font-mono text-amber-600">{{ $occupiedBedsCount }}</div>
            <p class="text-xs text-slate-500 mt-1">
                BOR: {{ $totalBedsCount > 0 ? round(($occupiedBedsCount / $totalBedsCount) * 100, 1) : 0 }}%
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Tempat Tidur Siap Pakai (Available)</span>
            <div class="text-3xl font-black font-mono text-emerald-600">{{ $availableBedsCount }}</div>
            <p class="text-xs text-slate-500 mt-1">Siap untuk pasien baru</p>
        </div>
    </div>

    <!-- Wards & Beds Grid Overview -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 flex items-center gap-2">
            <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            Denah Bangsal & Status Tempat Tidur
        </h3>

        <div class="space-y-6">
            @foreach($wards as $w)
                <div class="border border-slate-200 rounded-xl p-4 bg-slate-50/50">
                    <div class="flex items-center justify-between mb-3">
                        <span class="font-bold text-slate-900 text-sm">{{ $w->name }} ({{ $w->code }})</span>
                        <span class="text-xs text-slate-500">Kelas: {{ $w->class ?? 'Standar' }} &bull; {{ $w->floor_location ?? 'Lantai 2' }}</span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-2.5">
                        @foreach($w->rooms as $r)
                            @foreach($r->beds as $b)
                                <div class="p-2.5 rounded-lg border text-center {{ $b->status === 'AVAILABLE' ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-red-50 border-red-200 text-red-900' }}">
                                    <span class="text-[10px] font-bold block font-mono">{{ $r->room_number }}-{{ $b->bed_number }}</span>
                                    <span class="text-[9px] font-semibold uppercase block mt-0.5">
                                        {{ $b->status === 'AVAILABLE' ? 'KOSONG' : 'TERISI' }}
                                    </span>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Active Inpatient Admissions Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900">Daftar Pasien Rawat Inap Aktif ({{ $activeAdmissions->count() }})</h3>
        </div>

        @if($activeAdmissions->isEmpty())
            <div class="p-12 text-center text-slate-400 text-xs">
                Tidak ada pasien rawat inap yang sedang dirawat saat ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">No. Registrasi</th>
                            <th class="px-6 py-4">Pasien</th>
                            <th class="px-6 py-4">Lokasi Bed & Bangsal</th>
                            <th class="px-6 py-4">Dokter Penanggung Jawab</th>
                            <th class="px-6 py-4">Tgl Masuk</th>
                            <th class="px-6 py-4">Diagnosis Awal</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($activeAdmissions as $adm)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-xs text-slate-900">
                                    {{ $adm->admission_number }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $adm->patient->full_name }}</div>
                                    <div class="text-xs font-mono text-slate-400">RM: {{ $adm->patient->medical_record_number }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs font-semibold text-teal-800">
                                    {{ $adm->bed->room->ward->name }} - Bed {{ $adm->bed->bed_number }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    {{ $adm->doctor->full_name }}
                                </td>
                                <td class="px-6 py-4 text-xs whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($adm->admission_date)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-xs max-w-xs truncate">
                                    {{ $adm->diagnosis_initial }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <button type="button" @click="activeAdmission = {{ Js::from($adm) }}; dischargeModal = true" class="px-3 py-1.5 rounded-lg border border-red-300 bg-red-50 hover:bg-red-100 text-red-700 font-bold transition-colors">
                                        Pulangkan (Discharge)
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Modal Admit Patient -->
    <div x-show="admitModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
        <div @click.away="admitModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 sm:p-8 shadow-xl border border-slate-200 max-h-[90vh] overflow-y-auto">
            <h3 class="text-lg font-bold text-slate-900 mb-1">Penerimaan Pasien Rawat Inap (Admission)</h3>
            <p class="text-xs text-slate-500 mb-6">Pilih pasien, dokter penanggung jawab pelayanan (DPJP), dan alokasikan tempat tidur yang kosong.</p>

            <form method="POST" action="{{ route('staff.nurse.admit') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Pilih Pasien <span class="text-red-500">*</span>
                    </label>
                    <select name="patient_id" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="">-- Pilih Pasien --</option>
                        @foreach($patients as $p)
                            <option value="{{ $p->id }}">{{ $p->full_name }} (RM: {{ $p->medical_record_number }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Dokter DPJP <span class="text-red-500">*</span>
                    </label>
                    <select name="doctor_id" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="">-- Pilih Dokter --</option>
                        @foreach($doctors as $d)
                            <option value="{{ $d->id }}">{{ $d->full_name }} ({{ $d->specialization }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Pilih Tempat Tidur (Bed Kosong) <span class="text-red-500">*</span>
                    </label>
                    <select name="bed_id" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="">-- Pilih Bed Kosong --</option>
                        @foreach($wards as $w)
                            <optgroup label="{{ $w->name }}">
                                @foreach($w->rooms as $r)
                                    @foreach($r->beds->where('status', 'AVAILABLE') as $b)
                                        <option value="{{ $b->id }}">{{ $w->name }} - Kamar {{ $r->room_number }} (Bed {{ $b->bed_number }}) - Rp {{ number_format($b->daily_rate, 0, ',', '.') }}/hari</option>
                                    @endforeach
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Diagnosis Masuk Awal <span class="text-red-500">*</span>
                    </label>
                    <textarea name="diagnosis_initial" rows="3" required placeholder="Diagnosis klinis saat pasien masuk rawat inap..." class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" @click="admitModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors">
                        Simpan & Kunci Tempat Tidur
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Discharge Patient -->
    <div x-show="dischargeModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
        <div @click.away="dischargeModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
            <h3 class="text-base font-bold text-slate-900 mb-1">Pemulangan Pasien Rawat Inap (Discharge)</h3>
            <p class="text-xs text-slate-500 mb-4" x-text="activeAdmission ? 'Pasien: ' + activeAdmission.patient.full_name : ''"></p>

            <form method="POST" :action="activeAdmission ? `/staff/nurse/discharge/${activeAdmission.id}` : '#'" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Diagnosis Akhir Pemulangan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="diagnosis_discharge" rows="3" required placeholder="Diagnosis final dan kondisi pasien saat dipulangkan..." class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-red-500 outline-hidden"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="dischargeModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white font-bold text-xs rounded-lg transition-colors">
                        Pulangkan & Terbitkan Tagihan Akhir
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
