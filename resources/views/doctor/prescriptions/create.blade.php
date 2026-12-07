@extends('layouts.portal')

@section('title', 'Buat Resep Obat Elektronik')
@section('page-title', 'Tulis Resep Farmasi')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{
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
    <div>
        <a href="{{ route('doctor.prescriptions.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Resep
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Formulir e-Prescription Langsung</h2>
                <p class="text-xs text-slate-500 mt-0.5">Resep akan langsung diteruskan ke sistem antrean Instalasi Farmasi untuk disiapkan dan diserahkan.</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-teal-50 border border-teal-200 text-teal-800 text-xs font-bold font-mono">
                SIMRS e-Prescribing
            </span>
        </div>

        @if($errors->any())
            <div class="m-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
                <strong class="font-bold block mb-1">Gagal Menerbitkan Resep:</strong>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('doctor.prescriptions.store') }}" class="p-6 space-y-6">
            @csrf

            <!-- Patient Selection & Notes (Compact 2-Column Grid) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="patient_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Pilih Pasien Penerima Resep <span class="text-rose-500">*</span>
                    </label>
                    <select id="patient_id" name="patient_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="">-- Pilih Pasien Terdaftar --</option>
                        @foreach($patients as $pt)
                            <option value="{{ $pt->id }}" {{ (old('patient_id', $selectedPatientId) == $pt->id) ? 'selected' : '' }}>
                                {{ $pt->full_name }} (RM: {{ $pt->medical_record_number }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Catatan Dokter untuk Apoteker (Opsional)
                    </label>
                    <input type="text" id="notes" name="notes" value="{{ old('notes') }}" placeholder="Cth: Pasien alergi penisilin, ganti sediaan sirup bila perlu..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>
            </div>

            <!-- Medicines Dynamic List -->
            <div class="space-y-3 pt-2 border-t border-slate-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                        Daftar Obat & Aturan Pakai
                    </h3>
                    <button type="button" @click="addItem()" class="px-3 py-1.5 bg-teal-50 hover:bg-teal-100 text-teal-800 text-xs font-bold rounded-lg border border-teal-200 transition-colors flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        + Tambah Obat
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(it, idx) in items" :key="idx">
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] font-bold uppercase text-slate-500 font-mono" x-text="'Obat #' + (idx + 1)"></span>
                                <button type="button" @click="removeItem(idx)" x-show="items.length > 1" class="text-rose-600 hover:text-rose-800 text-xs font-semibold flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Hapus
                                </button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                                <div class="sm:col-span-2">
                                    <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Nama Obat & Sediaan <span class="text-rose-500">*</span></label>
                                    <select :name="'items['+idx+'][medicine_id]'" x-model="it.medicine_id" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-1 focus:ring-teal-500 outline-hidden bg-white">
                                        <option value="">-- Pilih Obat --</option>
                                        <template x-for="m in medicines" :key="m.id">
                                            <option :value="m.id" x-text="m.name + ' (Stok: ' + m.stock + ' ' + m.unit + ')'"></option>
                                        </template>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Dosis <span class="text-rose-500">*</span></label>
                                    <input type="text" :name="'items['+idx+'][dosage]'" x-model="it.dosage" required placeholder="500 mg" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-1 focus:ring-teal-500 outline-hidden bg-white">
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Frekuensi <span class="text-rose-500">*</span></label>
                                    <input type="text" :name="'items['+idx+'][frequency]'" x-model="it.frequency" required placeholder="3x1 sehari" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-1 focus:ring-teal-500 outline-hidden bg-white">
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Durasi <span class="text-rose-500">*</span></label>
                                    <input type="text" :name="'items['+idx+'][duration]'" x-model="it.duration" required placeholder="5 hari" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-1 focus:ring-teal-500 outline-hidden bg-white">
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Jumlah <span class="text-rose-500">*</span></label>
                                    <input type="number" :name="'items['+idx+'][quantity]'" x-model="it.quantity" min="1" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono text-center focus:ring-1 focus:ring-teal-500 outline-hidden bg-white">
                                </div>

                                <div class="sm:col-span-2 lg:col-span-6">
                                    <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Instruksi Penggunaan Tambahan</label>
                                    <input type="text" :name="'items['+idx+'][instruction]'" x-model="it.instruction" placeholder="Cth: Diminum sesudah makan, habiskan sesuai anjuran" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-1 focus:ring-teal-500 outline-hidden bg-white">
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('doctor.prescriptions.index') }}" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    Kirim Resep ke Farmasi &rarr;
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
