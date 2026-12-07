@extends('layouts.portal')

@section('title', 'Asuhan Keperawatan ' . $admission->patient->full_name)
@section('page-title', 'Buku Rawat Inap & Asuhan Keperawatan')

@section('content')
<div class="space-y-6" x-data="{ transferModalOpen: false, medModalOpen: false, ttvModalOpen: false }">

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <a href="{{ route('staff.nurse.index') }}" class="text-slate-400 hover:text-slate-600 text-xs font-semibold">&larr; Kembali</a>
                <span class="text-slate-300">|</span>
                <span class="font-mono font-bold text-slate-800 text-xs">{{ $admission->admission_number }}</span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800">
                    {{ $admission->status }}
                </span>
            </div>
            <h2 class="text-xl font-black text-slate-900 mt-2">{{ $admission->patient->full_name }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Bed: <span class="font-bold text-teal-700 font-mono">{{ $admission->bed->bed_number }}</span> (Kamar {{ $admission->bed->room->room_number }} - {{ $admission->bed->room->ward->name }}) &bull; 
                DPJP: <span class="font-semibold text-slate-700">{{ $admission->doctor->user->name ?? '-' }}</span>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button @click="ttvModalOpen = true" type="button" class="px-3.5 py-2 bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                + Observasi TTV / Asuhan
            </button>
            <button @click="medModalOpen = true" type="button" class="px-3.5 py-2 bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                + Berikan Obat Pasien
            </button>
            <button @click="transferModalOpen = true" type="button" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                Pindah Bed / Kamar
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-800 space-y-1">
            @foreach($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Left: Observasi TTV & Keperawatan Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Riwayat Observasi Tanda Vital (TTV)</h3>
                    <p class="text-xs text-slate-500">Pencatatan tensi, nadi, pernapasan, saturasi oksigen, suhu, dan skala nyeri.</p>
                </div>
                <button @click="ttvModalOpen = true" class="text-xs font-semibold text-teal-600 hover:underline">+ Catat TTV</button>
            </div>

            <div class="overflow-x-auto max-h-96">
                <table class="w-full text-left border-collapse text-xs">
                    <thead class="sticky top-0 bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold">
                        <tr>
                            <th class="py-2.5 px-3">Waktu</th>
                            <th class="py-2.5 px-2">TD</th>
                            <th class="py-2.5 px-2">HR</th>
                            <th class="py-2.5 px-2">Suhu</th>
                            <th class="py-2.5 px-2">RR</th>
                            <th class="py-2.5 px-2">SpO2</th>
                            <th class="py-2.5 px-2">Nyeri</th>
                            <th class="py-2.5 px-3">Perawat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($admission->nursingRecords as $nr)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-2.5 px-3 font-mono font-medium text-slate-800">
                                    {{ $nr->record_datetime->format('d/m H:i') }}
                                    <span class="text-[10px] text-slate-400 block">{{ $nr->shift }}</span>
                                </td>
                                <td class="py-2.5 px-2 font-mono font-bold">{{ $nr->systolic && $nr->diastolic ? $nr->systolic . '/' . $nr->diastolic : '-' }}</td>
                                <td class="py-2.5 px-2 font-mono">{{ $nr->heart_rate ?? '-' }}</td>
                                <td class="py-2.5 px-2 font-mono">{{ $nr->temperature ?? '-' }}°C</td>
                                <td class="py-2.5 px-2 font-mono">{{ $nr->respiratory_rate ?? '-' }}</td>
                                <td class="py-2.5 px-2 font-mono">{{ $nr->oxygen_saturation ?? '-' }}%</td>
                                <td class="py-2.5 px-2 font-mono font-bold {{ ($nr->pain_scale ?? 0) >= 5 ? 'text-rose-600' : 'text-slate-700' }}">{{ $nr->pain_scale ?? 0 }}/10</td>
                                <td class="py-2.5 px-3 text-slate-600 truncate">{{ $nr->nurse->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-6 text-center text-slate-400">Belum ada observasi TTV tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right: Medication Administration Record (MAR) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Pemberian Obat Rawat Inap (MAR)</h3>
                    <p class="text-xs text-slate-500">Checklist pemberian obat oral, injeksi, infus, dan supositoria.</p>
                </div>
                <button @click="medModalOpen = true" class="text-xs font-semibold text-purple-600 hover:underline">+ Beri Obat</button>
            </div>

            <div class="overflow-x-auto max-h-96">
                <table class="w-full text-left border-collapse text-xs">
                    <thead class="sticky top-0 bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold">
                        <tr>
                            <th class="py-2.5 px-3">Waktu</th>
                            <th class="py-2.5 px-3">Nama Obat</th>
                            <th class="py-2.5 px-2">Dosis</th>
                            <th class="py-2.5 px-2">Rute</th>
                            <th class="py-2.5 px-2 text-center">Status</th>
                            <th class="py-2.5 px-3">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($admission->inpatientMedications as $med)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-2.5 px-3 font-mono font-medium text-slate-800">{{ $med->administered_at->format('d/m H:i') }}</td>
                                <td class="py-2.5 px-3 font-bold text-slate-900">{{ $med->medicine->name }}</td>
                                <td class="py-2.5 px-2 font-mono font-semibold text-teal-700">{{ $med->dose_given }}</td>
                                <td class="py-2.5 px-2 font-semibold text-slate-600">{{ $med->route }}</td>
                                <td class="py-2.5 px-2 text-center">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $med->status === 'GIVEN' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $med->status }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 text-slate-600 truncate">{{ $med->nurse->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-400">Belum ada riwayat obat diberikan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- MODAL 1: INPUT OBSERVASI TTV -->
    <div x-show="ttvModalOpen" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 flex items-center justify-center p-4" style="display: none;" x-cloak>
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4" @click.away="ttvModalOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-slate-900">Catat Observasi TTV & Asuhan Keperawatan</h3>
                <button @click="ttvModalOpen = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form action="{{ route('staff.nurse.admissions.nursing-record.store', $admission) }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Waktu Observasi *</label>
                        <input type="datetime-local" name="record_datetime" value="{{ date('Y-m-d\TH:i') }}" required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Shift Kerja *</label>
                        <select name="shift" required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">
                            <option value="MORNING">Pagi (Morning)</option>
                            <option value="AFTERNOON">Sore (Afternoon)</option>
                            <option value="NIGHT">Malam (Night)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-3 bg-slate-50 rounded-xl">
                    <div>
                        <label class="block text-[10px] text-slate-500 font-semibold mb-1">Sistolik (mmHg)</label>
                        <input type="number" name="systolic" placeholder="120" min="40" max="300" class="w-full text-xs rounded-lg border border-slate-200 px-2 py-1.5 font-mono">
                    </div>
                    <div>
                        <label class="block text-[10px] text-slate-500 font-semibold mb-1">Diastolik (mmHg)</label>
                        <input type="number" name="diastolic" placeholder="80" min="20" max="200" class="w-full text-xs rounded-lg border border-slate-200 px-2 py-1.5 font-mono">
                    </div>
                    <div>
                        <label class="block text-[10px] text-slate-500 font-semibold mb-1">Nadi (x/m)</label>
                        <input type="number" name="heart_rate" placeholder="80" min="30" max="250" class="w-full text-xs rounded-lg border border-slate-200 px-2 py-1.5 font-mono">
                    </div>
                    <div>
                        <label class="block text-[10px] text-slate-500 font-semibold mb-1">Suhu (°C)</label>
                        <input type="number" step="0.1" name="temperature" placeholder="36.5" min="30" max="45" class="w-full text-xs rounded-lg border border-slate-200 px-2 py-1.5 font-mono">
                    </div>
                    <div>
                        <label class="block text-[10px] text-slate-500 font-semibold mb-1">RR (x/m)</label>
                        <input type="number" name="respiratory_rate" placeholder="18" min="5" max="80" class="w-full text-xs rounded-lg border border-slate-200 px-2 py-1.5 font-mono">
                    </div>
                    <div>
                        <label class="block text-[10px] text-slate-500 font-semibold mb-1">SpO2 (%)</label>
                        <input type="number" step="0.1" name="oxygen_saturation" placeholder="98" min="50" max="100" class="w-full text-xs rounded-lg border border-slate-200 px-2 py-1.5 font-mono">
                    </div>
                    <div>
                        <label class="block text-[10px] text-slate-500 font-semibold mb-1">Skala Nyeri (0-10)</label>
                        <input type="number" name="pain_scale" placeholder="0" min="0" max="10" class="w-full text-xs rounded-lg border border-slate-200 px-2 py-1.5 font-mono">
                    </div>
                    <div>
                        <label class="block text-[10px] text-slate-500 font-semibold mb-1">GCS (E_V_M_)</label>
                        <input type="text" name="gcs" placeholder="E4V5M6" class="w-full text-xs rounded-lg border border-slate-200 px-2 py-1.5 font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Asuhan Keperawatan / Tindakan Perawat</label>
                    <textarea name="nursing_assessment" rows="2" placeholder="Observasi tetesan infus, ganti cairan, bersihkan luka..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button @click="ttvModalOpen = false" type="button" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-white bg-teal-600 hover:bg-teal-700 font-semibold rounded-xl shadow-xs">Simpan TTV & Asuhan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: INPUT PEMBERIAN OBAT (MEDICATION) -->
    <div x-show="medModalOpen" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 flex items-center justify-center p-4" style="display: none;" x-cloak>
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4" @click.away="medModalOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-slate-900">Catat Pemberian Obat Rawat Inap</h3>
                <button @click="medModalOpen = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form action="{{ route('staff.nurse.admissions.medication.store', $admission) }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Obat Farmasi *</label>
                    <select name="medicine_id" required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">
                        <option value="">-- Pilih Obat --</option>
                        @foreach($medicines as $medItem)
                            <option value="{{ $medItem->id }}">{{ $medItem->name }} (Stok: {{ $medItem->stock }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Dosis yang Diberikan *</label>
                        <input type="text" name="dose_given" placeholder="Contoh: 500 mg, 1 ampul" required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Rute Pemberian *</label>
                        <select name="route" required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 font-semibold">
                            <option value="ORAL">ORAL (Minum)</option>
                            <option value="IV">IV (Intravena)</option>
                            <option value="IM">IM (Intramuskular)</option>
                            <option value="SC">SC (Subkutan)</option>
                            <option value="TOPICAL">TOPICAL (Oles)</option>
                            <option value="INHALATION">INHALATION (Nebulizer)</option>
                            <option value="RECTAL">RECTAL (Anus)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Waktu Pemberian *</label>
                        <input type="datetime-local" name="administered_at" value="{{ date('Y-m-d\TH:i') }}" required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status Pemberian *</label>
                        <select name="status" required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 font-bold">
                            <option value="GIVEN" selected>GIVEN (Sudah Diberikan)</option>
                            <option value="SKIPPED">SKIPPED (Dilewati / Pasien Menolak)</option>
                            <option value="HELD">HELD (Ditunda Dokter)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tambahan</label>
                    <input type="text" name="notes" placeholder="Reaksi obat, keluhan setelah minum obat..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button @click="medModalOpen = false" type="button" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-white bg-purple-600 hover:bg-purple-700 font-semibold rounded-xl shadow-xs">Simpan Pemberian Obat</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: PINDAH TEMPAT TIDUR (BED TRANSFER) -->
    <div x-show="transferModalOpen" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 flex items-center justify-center p-4" style="display: none;" x-cloak>
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4" @click.away="transferModalOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-slate-900">Pindah Tempat Tidur (Bed Transfer)</h3>
                <button @click="transferModalOpen = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form action="{{ route('staff.nurse.admissions.transfer-bed', $admission) }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-xs">
                    <span class="text-slate-500 block">Bed Saat Ini:</span>
                    <span class="font-bold text-slate-900">{{ $admission->bed->bed_number }} ({{ $admission->bed->room->room_class }} - {{ $admission->bed->room->ward->name }})</span>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Tempat Tidur Tujuan (Tersedia) *</label>
                    <select name="bed_id" required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">
                        <option value="">-- Pilih Bed Kosong --</option>
                        @foreach($availableBeds as $b)
                            <option value="{{ $b->id }}">{{ $b->bed_number }} &bull; {{ $b->room->room_class }} &bull; {{ $b->room->ward->name }} (Kamar {{ $b->room->room_number }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button @click="transferModalOpen = false" type="button" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-white bg-teal-600 hover:bg-teal-700 font-semibold rounded-xl shadow-xs">Pindahkan Pasien Sekarang</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
