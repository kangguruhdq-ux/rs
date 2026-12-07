@extends('layouts.portal')

@section('title', 'Instalasi Farmasi & Penyerahan Obat')
@section('page-title', 'Farmasi & Dispensing Obat')

@section('content')
<div class="space-y-6" x-data="{
    addPrescriptionModal: false,
    editPrescriptionModal: false,
    activeRx: { id: null, prescription_number: '', status: 'PENDING', doctor_id: '', notes: '' },
    medicines: {{ Js::from($medicines) }},
    items: [
        { medicine_id: '', dosage: '1 tablet', frequency: '3x1 hari', duration: '5 hari', instruction: 'Sesudah makan', quantity: 10 }
    ],
    addItem() {
        this.items.push({ medicine_id: '', dosage: '1 tablet', frequency: '3x1 hari', duration: '5 hari', instruction: 'Sesudah makan', quantity: 10 });
    },
    removeItem(idx) {
        if (this.items.length > 1) {
            this.items.splice(idx, 1);
        }
    }
}">
    <!-- Header & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Antrean Penyerahan & Resep Obat Farmasi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola penyiapan, peracikan, peresepan langsung, dan serah terima obat resep pasien.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" @click="addPrescriptionModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                + Buat Resep Baru
            </button>
            <a href="{{ route('staff.pharmacy.inventory') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition-colors shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                Kelola Stok & Inventaris
            </a>
        </div>
    </div>

    <!-- Status Tabs & Filter -->
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <a href="{{ request()->fullUrlWithQuery(['status' => 'PENDING']) }}" class="px-3.5 py-1.5 rounded-xl font-bold transition-colors flex items-center gap-1.5 {{ $status === 'PENDING' ? 'bg-amber-500 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <span>Menunggu Disiapkan</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] font-mono {{ $status === 'PENDING' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">
                    {{ $counts['pending'] }}
                </span>
            </a>

            <a href="{{ request()->fullUrlWithQuery(['status' => 'PROCESSING']) }}" class="px-3.5 py-1.5 rounded-xl font-bold transition-colors flex items-center gap-1.5 {{ $status === 'PROCESSING' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <span>Sedang Diracik</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] font-mono {{ $status === 'PROCESSING' ? 'bg-white/20 text-white' : 'bg-blue-100 text-blue-800' }}">
                    {{ $counts['processing'] }}
                </span>
            </a>

            <a href="{{ request()->fullUrlWithQuery(['status' => 'READY']) }}" class="px-3.5 py-1.5 rounded-xl font-bold transition-colors flex items-center gap-1.5 {{ $status === 'READY' ? 'bg-purple-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <span>Siap Diambil</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] font-mono {{ $status === 'READY' ? 'bg-white/20 text-white' : 'bg-purple-100 text-purple-800' }}">
                    {{ $counts['ready'] }}
                </span>
            </a>

            <a href="{{ request()->fullUrlWithQuery(['status' => 'DISPENSED']) }}" class="px-3.5 py-1.5 rounded-xl font-bold transition-colors flex items-center gap-1.5 {{ $status === 'DISPENSED' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <span>Selesai Diserahkan</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] font-mono {{ $status === 'DISPENSED' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">
                    {{ $counts['dispensed'] }}
                </span>
            </a>

            <a href="{{ request()->fullUrlWithQuery(['status' => 'ALL']) }}" class="px-3 py-1.5 rounded-xl font-bold transition-colors flex items-center gap-1.5 {{ $status === 'ALL' ? 'bg-slate-800 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <span>Semua ({{ $counts['all'] }})</span>
            </a>
        </div>

        <!-- Search Form -->
        <form method="GET" action="{{ url()->current() }}" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Resep, Pasien, Dokter..." class="pl-8 pr-3 py-1.5 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal-500 outline-hidden w-64 bg-white">
                <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <button type="submit" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 rounded-xl text-xs font-semibold text-slate-700">Cari</button>
            @if(request('search'))
                <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="text-xs text-rose-600 font-semibold hover:underline">Reset</a>
            @endif
        </form>
    </div>

    <!-- Prescriptions Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($prescriptions->isEmpty())
            <div class="p-12 text-center text-slate-400 text-xs">
                Tidak ada resep obat dengan filter yang dipilih saat ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Kode Resep & Status</th>
                            <th class="px-6 py-4">Pasien</th>
                            <th class="px-6 py-4">Dokter Peresep</th>
                            <th class="px-6 py-4">Daftar Obat</th>
                            <th class="px-6 py-4 text-right">Total Biaya</th>
                            <th class="px-6 py-4">Waktu Peresepan</th>
                            <th class="px-6 py-4 text-right">Aksi & CRUD</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($prescriptions as $p)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-mono font-black text-xs text-slate-900">
                                        {{ $p->prescription_number ?? $p->prescription_code }}
                                    </div>
                                    @php
                                        $badgeColor = match($p->status) {
                                            'DISPENSED' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                            'PENDING' => 'bg-amber-100 text-amber-800 border-amber-200',
                                            'PROCESSING' => 'bg-blue-100 text-blue-800 border-blue-200',
                                            'READY' => 'bg-purple-100 text-purple-800 border-purple-200',
                                            'CANCELLED' => 'bg-rose-100 text-rose-800 border-rose-200',
                                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                                        };
                                    @endphp
                                    <span class="inline-block px-2 py-0.5 mt-1 rounded text-[10px] font-black uppercase border {{ $badgeColor }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900 text-xs">{{ $p->patient->full_name }}</div>
                                    <div class="text-[11px] font-mono text-slate-400">RM: {{ $p->patient->medical_record_number }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <div class="font-semibold text-slate-800">{{ $p->doctor->full_name }}</div>
                                    <div class="text-[11px] text-teal-700">{{ $p->doctor->clinic->name ?? 'Poliklinik' }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <div class="space-y-1">
                                        @foreach($p->items->take(2) as $item)
                                            <div>&bull; {{ $item->medicine->name }} ({{ $item->quantity }} {{ $item->medicine->unit }})</div>
                                        @endforeach
                                        @if($p->items->count() > 2)
                                            <span class="text-[10px] text-slate-400 font-bold">+{{ $p->items->count() - 2 }} obat lainnya</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap font-mono font-bold text-xs text-slate-900">
                                    Rp {{ number_format($p->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-xs whitespace-nowrap">
                                    <div>{{ $p->created_at->format('d/m/Y') }}</div>
                                    <div class="text-slate-400 font-mono text-[11px]">{{ $p->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if($p->status !== 'DISPENSED' && $p->status !== 'CANCELLED')
                                            <a href="{{ route('staff.pharmacy.show', $p) }}" class="px-2.5 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-bold text-[11px] transition-colors shadow-2xs">
                                                Serah Obat
                                            </a>
                                        @else
                                            <a href="{{ route('staff.pharmacy.show', $p) }}" class="px-2.5 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-[11px] transition-colors">
                                                Rincian
                                            </a>
                                        @endif

                                        <!-- Edit Modal Trigger -->
                                        <button type="button"
                                            @click="activeRx = { id: {{ $p->id }}, prescription_number: '{{ $p->prescription_number }}', status: '{{ $p->status }}', doctor_id: '{{ $p->doctor_id }}', notes: '{{ addslashes($p->notes ?? '') }}' }; editPrescriptionModal = true"
                                            class="p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-slate-600 transition-colors"
                                            title="Edit Resep & Status">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>

                                        <!-- Delete Form -->
                                        <form method="POST" action="{{ route('staff.pharmacy.prescriptions.destroy', $p) }}" onsubmit="return confirm('Hapus resep {{ $p->prescription_number }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg border border-rose-200 bg-white hover:bg-rose-50 text-rose-600 transition-colors" title="Hapus Resep">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $prescriptions->links() }}
            </div>
        @endif
    </div>

    <!-- MODAL 1: BUAT RESEP BARU (Teleported & Compact 2-Column Grid) -->
    <template x-teleport="body">
        <div x-show="addPrescriptionModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto p-4 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs">
            <div @click.away="addPrescriptionModal = false" class="bg-white rounded-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto p-6 shadow-2xl border border-slate-200">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Terbitkan Resep / Antrean Farmasi Baru</h3>
                        <p class="text-[11px] text-slate-500">Input resep manual untuk pasien rawat jalan atau resep khusus.</p>
                    </div>
                    <button type="button" @click="addPrescriptionModal = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('staff.pharmacy.store') }}" class="space-y-4">
                    @csrf

                    <!-- 2-Column Grid Header -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="rx_patient_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Pasien <span class="text-rose-500">*</span>
                            </label>
                            <select id="rx_patient_id" name="patient_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                                <option value="">-- Pilih Pasien --</option>
                                @foreach($patients as $pt)
                                    <option value="{{ $pt->id }}">{{ $pt->full_name }} (RM: {{ $pt->medical_record_number }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="rx_doctor_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Dokter Peresep <span class="text-rose-500">*</span>
                            </label>
                            <select id="rx_doctor_id" name="doctor_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                                <option value="">-- Pilih Dokter --</option>
                                @foreach($doctors as $dr)
                                    <option value="{{ $dr->id }}">{{ $dr->full_name }} ({{ $dr->clinic->name ?? 'Dokter' }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="rx_status" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Status Awal Antrean <span class="text-rose-500">*</span>
                            </label>
                            <select id="rx_status" name="status" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                                <option value="PENDING" selected>Menunggu Disiapkan (PENDING)</option>
                                <option value="PROCESSING">Sedang Diracik (PROCESSING)</option>
                                <option value="READY">Siap Diambil (READY)</option>
                                <option value="DISPENSED">Langsung Serahkan & Potong Stok (DISPENSED)</option>
                            </select>
                        </div>

                        <div>
                            <label for="rx_notes" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Catatan / Instruksi Tambahan
                            </label>
                            <input type="text" id="rx_notes" name="notes" placeholder="Cth: Resep dokter luar, pasien segera ambil" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                        </div>
                    </div>

                    <!-- Items Dynamic List -->
                    <div class="pt-3 border-t border-slate-100 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-600">Daftar Item Obat yang Diresepkan:</span>
                            <button type="button" @click="addItem()" class="px-2.5 py-1 bg-teal-50 hover:bg-teal-100 text-teal-800 text-[11px] font-bold rounded-lg border border-teal-200">
                                + Tambah Baris Obat
                            </button>
                        </div>

                        <div class="space-y-2 max-h-56 overflow-y-auto pr-1">
                            <template x-for="(it, idx) in items" :key="idx">
                                <div class="p-3 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2">
                                    <div class="grid grid-cols-1 sm:grid-cols-6 gap-2">
                                        <div class="sm:col-span-3">
                                            <label class="block text-[10px] font-bold text-slate-600 uppercase mb-0.5">Obat</label>
                                            <select :name="'items['+idx+'][medicine_id]'" x-model="it.medicine_id" required class="w-full px-2 py-1.5 rounded-lg border border-slate-300 text-xs focus:ring-1 focus:ring-teal-500 outline-hidden bg-white">
                                                <option value="">-- Pilih Obat --</option>
                                                <template x-for="m in medicines" :key="m.id">
                                                    <option :value="m.id" x-text="m.name + ' (Stok: ' + m.stock + ')'"></option>
                                                </template>
                                            </select>
                                        </div>

                                        <div class="sm:col-span-2">
                                            <label class="block text-[10px] font-bold text-slate-600 uppercase mb-0.5">Dosis & Aturan</label>
                                            <input type="text" :name="'items['+idx+'][dosage]'" x-model="it.dosage" required placeholder="500 mg, 3x1" class="w-full px-2 py-1.5 rounded-lg border border-slate-300 text-xs focus:ring-1 focus:ring-teal-500 outline-hidden bg-white">
                                        </div>

                                        <div class="flex items-end gap-1.5">
                                            <div class="flex-1">
                                                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-0.5">Qty</label>
                                                <input type="number" :name="'items['+idx+'][quantity]'" x-model="it.quantity" min="1" required class="w-full px-2 py-1.5 rounded-lg border border-slate-300 text-xs font-mono text-center focus:ring-1 focus:ring-teal-500 outline-hidden bg-white">
                                            </div>
                                            <button type="button" @click="removeItem(idx)" x-show="items.length > 1" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="addPrescriptionModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors">
                            Simpan & Terbitkan Resep
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    <!-- MODAL 2: EDIT RESEP & STATUS (Teleported) -->
    <template x-teleport="body">
        <div x-show="editPrescriptionModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto p-4 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs">
            <div @click.away="editPrescriptionModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Edit Resep & Status Farmasi</h3>
                        <p class="text-[11px] text-teal-700 font-mono" x-text="activeRx.prescription_number"></p>
                    </div>
                    <button type="button" @click="editPrescriptionModal = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" :action="'{{ url('/staff/pharmacy/prescriptions') }}/' + activeRx.id" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="edit_status" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Status Antrean Resep <span class="text-rose-500">*</span>
                        </label>
                        <select id="edit_status" name="status" x-model="activeRx.status" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                            <option value="PENDING">Menunggu Disiapkan (PENDING)</option>
                            <option value="PROCESSING">Sedang Diracik (PROCESSING)</option>
                            <option value="READY">Siap Diambil (READY)</option>
                            <option value="DISPENSED">Selesai Diserahkan (DISPENSED)</option>
                            <option value="CANCELLED">Dibatalkan (CANCELLED)</option>
                        </select>
                    </div>

                    <div>
                        <label for="edit_doctor_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Dokter Peresep
                        </label>
                        <select id="edit_doctor_id" name="doctor_id" x-model="activeRx.doctor_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                            @foreach($doctors as $dr)
                                <option value="{{ $dr->id }}">{{ $dr->full_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="edit_notes" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Catatan Apoteker / Petugas
                        </label>
                        <textarea id="edit_notes" name="notes" x-model="activeRx.notes" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="editPrescriptionModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
@endsection
