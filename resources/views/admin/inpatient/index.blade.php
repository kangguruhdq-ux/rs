@extends('layouts.portal')

@section('title', 'Manajemen Kamar & Tempat Tidur')
@section('page-title', 'Rawat Inap & Bed Management')

@section('content')
<div class="space-y-6" x-data="{
    addRoomModal: false,
    editRoomModal: false,
    activeRoom: { id: null, ward_id: '', room_number: '', room_class: 'KELAS_1', price_per_day: 0 },
    addBedModal: false,
    selectedRoomId: '',
    editBedModal: false,
    activeBed: { id: null, room_id: '', bed_number: '', status: 'AVAILABLE' },
    addWardModal: false
}">
    <!-- Header & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Manajemen Kamar & Tempat Tidur Rawat Inap</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola master bangsal, kamar, tarif perawatan harian, kapasitas bed, serta monitoring status hunian (BOR).</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" @click="addWardModal = true" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-100 text-slate-700 font-semibold text-xs transition-colors shadow-xs">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                + Bangsal Baru
            </button>
            <button type="button" @click="addRoomModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-teal-600 bg-teal-50 hover:bg-teal-100 text-teal-800 font-semibold text-xs transition-colors shadow-xs">
                <svg class="w-4 h-4 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                + Tambah Kamar
            </button>
            <button type="button" @click="selectedRoomId = ''; addBedModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                + Tambah Bed
            </button>
        </div>
    </div>

    <!-- 4 Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Tempat Tidur</span>
            <div class="text-2xl font-black font-mono text-slate-900">{{ $stats['total_beds'] }}</div>
            <span class="text-[11px] text-slate-500 block mt-1">{{ $stats['total_rooms'] }} Kamar di {{ $stats['total_wards'] }} Bangsal</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Terisi (Occupied)</span>
            <div class="text-2xl font-black font-mono text-amber-600">{{ $stats['occupied_beds'] }}</div>
            <span class="text-[11px] text-slate-500 block mt-1">
                BOR: {{ $stats['total_beds'] > 0 ? round(($stats['occupied_beds'] / $stats['total_beds']) * 100, 1) : 0 }}%
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Tersedia (Available)</span>
            <div class="text-2xl font-black font-mono text-emerald-600">{{ $stats['available_beds'] }}</div>
            <span class="text-[11px] text-slate-500 block mt-1">Siap ditempati pasien baru</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Maintenance / Reserved</span>
            <div class="text-2xl font-black font-mono text-slate-500">{{ $stats['maintenance_beds'] }}</div>
            <span class="text-[11px] text-slate-400 block mt-1">Sterilisasi & reservasi</span>
        </div>
    </div>

    <!-- Ward & Room Bed Layout -->
    <div class="space-y-6">
        @if($wards->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-400">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <p class="text-sm font-semibold text-slate-700">Belum ada data bangsal rawat inap.</p>
                <p class="text-xs text-slate-400 mt-1">Silakan klik "+ Bangsal Baru" atau "+ Tambah Kamar" untuk memulai.</p>
            </div>
        @else
            @foreach($wards as $w)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 shadow-xs space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 gap-2">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-black text-slate-900 text-lg">{{ $w->name }}</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-600 border border-slate-200">
                                    Kebijakan Gender: {{ $w->gender_policy }}
                                </span>
                            </div>
                            @if($w->description)
                                <p class="text-xs text-slate-500 mt-0.5">{{ $w->description }}</p>
                            @endif
                        </div>
                        <div class="text-xs font-semibold text-slate-500">
                            {{ $w->rooms->count() }} Kamar &bull; {{ $w->rooms->sum(fn($r) => $r->beds->count()) }} Total Bed
                        </div>
                    </div>

                    @if($w->rooms->isEmpty())
                        <div class="p-6 text-center text-slate-400 text-xs bg-slate-50 rounded-xl border border-dashed border-slate-200">
                            Belum ada kamar di bangsal ini.
                            <button type="button" @click="activeRoom.ward_id = '{{ $w->id }}'; addRoomModal = true" class="text-teal-600 font-bold hover:underline ml-1">
                                + Tambah Kamar Sekarang
                            </button>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                            @foreach($w->rooms as $r)
                                <div class="bg-slate-50/70 border border-slate-200 rounded-2xl p-5 shadow-2xs hover:shadow-xs transition-shadow flex flex-col justify-between">
                                    <div>
                                        <!-- Room Header -->
                                        <div class="flex items-start justify-between pb-3 border-b border-slate-200 gap-2">
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <span class="font-black font-mono text-base text-slate-900">Kamar {{ $r->room_number }}</span>
                                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $r->room_class === 'VVIP' ? 'bg-purple-100 text-purple-800' : ($r->room_class === 'VIP' ? 'bg-indigo-100 text-indigo-800' : ($r->room_class === 'ICU' ? 'bg-rose-100 text-rose-800' : 'bg-teal-100 text-teal-800')) }}">
                                                        {{ str_replace('_', ' ', $r->room_class) }}
                                                    </span>
                                                </div>
                                                <span class="text-xs font-mono font-semibold text-slate-600 block mt-0.5">
                                                    Rp {{ number_format($r->price_per_day, 0, ',', '.') }}/hari
                                                </span>
                                            </div>

                                            <!-- Room Actions (Edit & Delete) -->
                                            <div class="flex items-center gap-1">
                                                <button type="button"
                                                    @click="activeRoom = { id: {{ $r->id }}, ward_id: {{ $r->ward_id }}, room_number: '{{ $r->room_number }}', room_class: '{{ $r->room_class }}', price_per_day: {{ $r->price_per_day }} }; editRoomModal = true"
                                                    class="p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-slate-600 transition-colors"
                                                    title="Edit Kamar">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                </button>
                                                <form method="POST" action="{{ route('admin.inpatient.rooms.destroy', $r) }}" onsubmit="return confirm('Hapus Kamar {{ $r->room_number }} beserta seluruh bed di dalamnya?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-1.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-600 transition-colors" title="Hapus Kamar">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Beds List in this Room -->
                                        <div class="mt-3 space-y-2.5">
                                            @forelse($r->beds as $b)
                                                <div class="p-3 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs transition-colors {{ $b->status === 'AVAILABLE' ? 'bg-emerald-50/70 border-emerald-200 text-emerald-950' : ($b->status === 'OCCUPIED' ? 'bg-rose-50 border-rose-200 text-rose-950' : 'bg-slate-100 border-slate-200 text-slate-800') }}">
                                                    <div>
                                                        <div class="flex items-center gap-1.5">
                                                            <span class="font-black font-mono text-sm">Bed {{ $b->bed_number }}</span>
                                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $b->status === 'AVAILABLE' ? 'bg-emerald-200/80 text-emerald-900' : ($b->status === 'OCCUPIED' ? 'bg-rose-600 text-white' : 'bg-slate-200 text-slate-700') }}">
                                                                {{ $b->status }}
                                                            </span>
                                                        </div>

                                                        @if($b->status === 'OCCUPIED' && $b->admissions->isNotEmpty())
                                                            <div class="text-[11px] text-rose-900 font-semibold mt-1">
                                                                Pasien: {{ $b->admissions->first()->patient->full_name }}
                                                                <span class="font-mono text-slate-500 font-normal">({{ $b->admissions->first()->patient->medical_record_number }})</span>
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <!-- Bed Actions -->
                                                    <div class="flex items-center justify-end gap-1.5 shrink-0">
                                                        @if($b->status !== 'OCCUPIED')
                                                            <!-- Status Quick Switch -->
                                                            <form method="POST" action="{{ route('admin.inpatient.beds.status', $b) }}">
                                                                @csrf
                                                                @method('PUT')
                                                                <select name="status" onchange="this.form.submit()" class="text-[11px] font-semibold py-1 px-1.5 rounded-lg border border-slate-300 bg-white cursor-pointer focus:ring-1 focus:ring-teal-500 outline-hidden">
                                                                    <option value="AVAILABLE" {{ $b->status === 'AVAILABLE' ? 'selected' : '' }}>Available</option>
                                                                    <option value="MAINTENANCE" {{ $b->status === 'MAINTENANCE' ? 'selected' : '' }}>Maintenance</option>
                                                                    <option value="RESERVED" {{ $b->status === 'RESERVED' ? 'selected' : '' }}>Reserved</option>
                                                                </select>
                                                            </form>

                                                            <!-- Edit Bed -->
                                                            <button type="button"
                                                                @click="activeBed = { id: {{ $b->id }}, room_id: {{ $b->room_id }}, bed_number: '{{ $b->bed_number }}', status: '{{ $b->status }}' }; editBedModal = true"
                                                                class="p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-slate-600 transition-colors"
                                                                title="Edit Bed">
                                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                            </button>

                                                            <!-- Delete Bed -->
                                                            <form method="POST" action="{{ route('admin.inpatient.beds.destroy', $b) }}" onsubmit="return confirm('Hapus tempat tidur Bed {{ $b->bed_number }}?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="p-1.5 rounded-lg border border-rose-200 bg-white hover:bg-rose-50 text-rose-600 transition-colors" title="Hapus Bed">
                                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                                </button>
                                                            </form>
                                                        @else
                                                            <span class="px-2 py-1 rounded-lg text-[10px] font-black uppercase bg-rose-600 text-white">
                                                                TERISI
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="p-4 text-center text-slate-400 text-xs italic bg-white rounded-xl border border-dashed border-slate-200">
                                                    Belum ada bed di kamar ini.
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>

                                    <!-- Quick Add Bed Button for this Room -->
                                    <div class="mt-4 pt-3 border-t border-slate-200">
                                        <button type="button" @click="selectedRoomId = '{{ $r->id }}'; addBedModal = true" class="w-full py-2 px-3 rounded-xl border border-dashed border-teal-500/50 hover:border-teal-600 hover:bg-teal-50/50 text-teal-700 font-semibold text-xs transition-colors flex items-center justify-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                            Tambah Bed ke Kamar {{ $r->room_number }}
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        @endif
    </div>

    <!-- MODAL 1: TAMBAH KAMAR BARU (Teleported & Compact 2-Col Grid) -->
    <template x-teleport="body">
        <div x-show="addRoomModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto p-4 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs">
            <div @click.away="addRoomModal = false" class="bg-white rounded-2xl max-w-lg w-full max-h-[88vh] overflow-y-auto p-6 shadow-2xl border border-slate-200">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Tambah Kamar Rawat Inap Baru</h3>
                    <button type="button" @click="addRoomModal = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('admin.inpatient.rooms.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="sm:col-span-2">
                            <label for="add_ward_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Bangsal / Gedung <span class="text-rose-500">*</span></label>
                            <select id="add_ward_id" name="ward_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                                <option value="">-- Pilih Bangsal --</option>
                                @foreach($wards as $w)
                                    <option value="{{ $w->id }}" :selected="activeRoom.ward_id == {{ $w->id }}">{{ $w->name }} ({{ $w->gender_policy }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="add_room_number" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Nomor / Nama Kamar <span class="text-rose-500">*</span></label>
                            <input id="add_room_number" type="text" name="room_number" required placeholder="Cth: 101, VIP-A" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                        </div>

                        <div>
                            <label for="add_room_class" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Kelas Kamar <span class="text-rose-500">*</span></label>
                            <select id="add_room_class" name="room_class" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                                <option value="VVIP">VVIP</option>
                                <option value="VIP">VIP</option>
                                <option value="KELAS_1" selected>Kelas 1</option>
                                <option value="KELAS_2">Kelas 2</option>
                                <option value="KELAS_3">Kelas 3</option>
                                <option value="ICU">ICU / ICCU</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="add_price_per_day" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Tarif Rawat Inap per Hari (Rp) <span class="text-rose-500">*</span></label>
                            <input id="add_price_per_day" type="number" name="price_per_day" required min="0" step="5000" placeholder="Cth: 350000" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="addRoomModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors">
                            Simpan Kamar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    <!-- MODAL 2: EDIT KAMAR (Teleported) -->
    <template x-teleport="body">
        <div x-show="editRoomModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto p-4 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs">
            <div @click.away="editRoomModal = false" class="bg-white rounded-2xl max-w-lg w-full max-h-[88vh] overflow-y-auto p-6 shadow-2xl border border-slate-200">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Edit Kamar Rawat Inap</h3>
                    <button type="button" @click="editRoomModal = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" :action="'{{ url('/admin/inpatient/rooms') }}/' + activeRoom.id" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="sm:col-span-2">
                            <label for="edit_ward_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Bangsal / Gedung <span class="text-rose-500">*</span></label>
                            <select id="edit_ward_id" name="ward_id" x-model="activeRoom.ward_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                                @foreach($wards as $w)
                                    <option value="{{ $w->id }}">{{ $w->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="edit_room_number" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Nomor / Nama Kamar <span class="text-rose-500">*</span></label>
                            <input id="edit_room_number" type="text" name="room_number" x-model="activeRoom.room_number" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                        </div>

                        <div>
                            <label for="edit_room_class" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Kelas Kamar <span class="text-rose-500">*</span></label>
                            <select id="edit_room_class" name="room_class" x-model="activeRoom.room_class" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                                <option value="VVIP">VVIP</option>
                                <option value="VIP">VIP</option>
                                <option value="KELAS_1">Kelas 1</option>
                                <option value="KELAS_2">Kelas 2</option>
                                <option value="KELAS_3">Kelas 3</option>
                                <option value="ICU">ICU / ICCU</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="edit_price_per_day" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Tarif Rawat Inap per Hari (Rp) <span class="text-rose-500">*</span></label>
                            <input id="edit_price_per_day" type="number" name="price_per_day" x-model="activeRoom.price_per_day" required min="0" step="5000" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="editRoomModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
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

    <!-- MODAL 3: TAMBAH BED BARU (Teleported) -->
    <template x-teleport="body">
        <div x-show="addBedModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto p-4 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs">
            <div @click.away="addBedModal = false" class="bg-white rounded-2xl max-w-lg w-full max-h-[88vh] overflow-y-auto p-6 shadow-2xl border border-slate-200">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Tambah Tempat Tidur (Bed)</h3>
                    <button type="button" @click="addBedModal = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('admin.inpatient.beds.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="sm:col-span-2">
                            <label for="add_bed_room_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Pilih Kamar Tujuan <span class="text-rose-500">*</span></label>
                            <select id="add_bed_room_id" name="room_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                                <option value="">-- Pilih Kamar --</option>
                                @foreach($allRooms as $r)
                                    <option value="{{ $r->id }}" :selected="selectedRoomId == {{ $r->id }}">Kamar {{ $r->room_number }} ({{ $r->ward->name }} - {{ str_replace('_', ' ', $r->room_class) }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="add_bed_number" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Nomor / Kode Bed <span class="text-rose-500">*</span></label>
                            <input id="add_bed_number" type="text" name="bed_number" required placeholder="Cth: A, B, 01" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                        </div>

                        <div>
                            <label for="add_bed_status" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Status Awal</label>
                            <select id="add_bed_status" name="status" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                                <option value="AVAILABLE" selected>Available (Siap Ditempati)</option>
                                <option value="MAINTENANCE">Maintenance (Perbaikan)</option>
                                <option value="RESERVED">Reserved (Dipesan)</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="addBedModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors">
                            Simpan Bed
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    <!-- MODAL 4: EDIT BED (Teleported) -->
    <template x-teleport="body">
        <div x-show="editBedModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto p-4 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs">
            <div @click.away="editBedModal = false" class="bg-white rounded-2xl max-w-lg w-full max-h-[88vh] overflow-y-auto p-6 shadow-2xl border border-slate-200">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Edit Tempat Tidur (Bed)</h3>
                    <button type="button" @click="editBedModal = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" :action="'{{ url('/admin/inpatient/beds') }}/' + activeBed.id" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="sm:col-span-2">
                            <label for="edit_bed_room_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Kamar <span class="text-rose-500">*</span></label>
                            <select id="edit_bed_room_id" name="room_id" x-model="activeBed.room_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                                @foreach($allRooms as $r)
                                    <option value="{{ $r->id }}">Kamar {{ $r->room_number }} ({{ $r->ward->name }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="edit_bed_number" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Nomor / Kode Bed <span class="text-rose-500">*</span></label>
                            <input id="edit_bed_number" type="text" name="bed_number" x-model="activeBed.bed_number" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                        </div>

                        <div>
                            <label for="edit_bed_status" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Status Bed <span class="text-rose-500">*</span></label>
                            <select id="edit_bed_status" name="status" x-model="activeBed.status" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                                <option value="AVAILABLE">Available (Siap Ditempati)</option>
                                <option value="MAINTENANCE">Maintenance (Perbaikan)</option>
                                <option value="RESERVED">Reserved (Dipesan)</option>
                                <option value="OCCUPIED" disabled>Occupied (Terisi Pasien)</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="editBedModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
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

    <!-- MODAL 5: TAMBAH BANGSAL BARU (Teleported) -->
    <template x-teleport="body">
        <div x-show="addWardModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto p-4 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs">
            <div @click.away="addWardModal = false" class="bg-white rounded-2xl max-w-lg w-full max-h-[88vh] overflow-y-auto p-6 shadow-2xl border border-slate-200">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Tambah Bangsal / Gedung Rawat Inap</h3>
                    <button type="button" @click="addWardModal = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('admin.inpatient.wards.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="sm:col-span-2">
                            <label for="ward_name" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Nama Bangsal / Gedung <span class="text-rose-500">*</span></label>
                            <input id="ward_name" type="text" name="name" required placeholder="Cth: Bangsal Teratai, Gedung A" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="ward_gender_policy" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Kebijakan Gender <span class="text-rose-500">*</span></label>
                            <select id="ward_gender_policy" name="gender_policy" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                                <option value="ALL">Semua Gender (Campur / Kamar Terpisah)</option>
                                <option value="MALE">Khusus Pria</option>
                                <option value="FEMALE">Khusus Wanita</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="ward_description" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">Keterangan / Lokasi Lantai</label>
                            <textarea id="ward_description" name="description" rows="2" placeholder="Cth: Lantai 3 Gedung Rawat Inap Barat" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden"></textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="addWardModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors">
                            Simpan Bangsal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
@endsection
