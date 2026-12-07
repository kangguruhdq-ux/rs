@extends('layouts.portal')

@section('title', 'Master Kamar Operasi')
@section('page-title', 'Manajemen Kamar Operasi (Operating Rooms)')

@section('content')
<div class="space-y-6" x-data="{ createModalOpen: false, editModalOpen: false, editData: {} }">

    <!-- Header & Action -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900">Kamar Operasi (Operating Rooms / OK)</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola master kamar bedah sentral, spesialisasi ruangan, lokasi, dan status operasional.</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="createModalOpen = true" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Kamar Operasi
            </button>
            <a href="{{ route('admin.surgeries.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-purple-50 hover:bg-purple-100 text-purple-700 border border-purple-200 text-xs font-semibold rounded-xl transition">
                Jadwal Operasi &rarr;
            </a>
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

    <!-- Cards Summary -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Kamar Operasi</span>
            <div class="text-2xl font-black font-mono text-slate-900">{{ $rooms->count() }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 block mb-1">Siap Digunakan (Aktif)</span>
            <div class="text-2xl font-black font-mono text-emerald-600">{{ $rooms->where('is_active', true)->count() }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-purple-600 block mb-1">Operasi Terjadwal</span>
            <div class="text-2xl font-black font-mono text-purple-600">{{ $rooms->sum('scheduled_count') }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block mb-1">Maintenance / Nonaktif</span>
            <div class="text-2xl font-black font-mono text-slate-600">{{ $rooms->where('is_active', false)->count() }}</div>
        </div>
    </div>

    <!-- Operating Rooms Table (CRUD) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Daftar Kamar Operasi Terdaftar</h3>
            <span class="text-xs text-slate-400 font-mono">{{ $rooms->count() }} Ruangan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold">
                        <th class="py-3 px-4">Kode Ruang</th>
                        <th class="py-3 px-4">Nama Kamar Operasi</th>
                        <th class="py-3 px-3">Tipe / Kategori</th>
                        <th class="py-3 px-4">Lokasi Gedung</th>
                        <th class="py-3 px-4">Catatan Peralatan</th>
                        <th class="py-3 px-3 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rooms as $room)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-900">
                                {{ $room->code }}
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-800">
                                {{ $room->name }}
                            </td>
                            <td class="py-3.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700">
                                    {{ $room->room_type }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $room->location ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-500 max-w-xs truncate">
                                {{ $room->equipment_notes ?? '-' }}
                            </td>
                            <td class="py-3.5 px-3 text-center">
                                @if($room->is_active)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-200 text-slate-700">
                                        Maintenance
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button @click="editData = {{ $room->toJson() }}; editModalOpen = true" type="button" class="px-2.5 py-1 text-slate-600 hover:text-teal-600 border border-slate-200 hover:border-teal-300 rounded-lg text-xs font-medium transition">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.operating-rooms.destroy', $room) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kamar operasi {{ $room->name }}?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 text-rose-600 hover:text-rose-700 border border-rose-200 hover:bg-rose-50 rounded-lg text-xs font-medium transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                Belum ada Kamar Operasi yang didaftarkan. Klik "Tambah Kamar Operasi" di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- CREATE MODAL -->
    <div x-show="createModalOpen" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 flex items-center justify-center p-4" style="display: none;" x-cloak>
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4" @click.away="createModalOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-slate-900">Tambah Kamar Operasi Baru</h3>
                <button @click="createModalOpen = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form action="{{ route('admin.operating-rooms.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Ruangan *</label>
                        <input type="text" name="code" placeholder="Contoh: OK-01" required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 font-mono uppercase focus:ring-2 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe Ruangan *</label>
                        <select name="room_type" required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 focus:ring-2 focus:ring-teal-500">
                            <option value="GENERAL">General / Umum</option>
                            <option value="MAJOR">Major Surgery</option>
                            <option value="MINOR">Minor Surgery</option>
                            <option value="EMERGENCY">Emergency / Cito</option>
                            <option value="CARDIAC">Bedah Jantung</option>
                            <option value="ORTHOPEDIC">Bedah Tulang</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kamar Operasi *</label>
                    <input type="text" name="name" placeholder="Contoh: Kamar Bedah Sentral 1 (Mayor)" required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi Gedung / Lantai</label>
                    <input type="text" name="location" placeholder="Contoh: Gedung Bedah Terpadu Lt. 3" class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Peralatan & Fasilitas Ruang</label>
                    <textarea name="equipment_notes" rows="3" placeholder="Contoh: Mesin Anestesi GE, Meja Operasi Elektrik, C-Arm Fluoroscopy, Lampu LED Ganda..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 focus:ring-2 focus:ring-teal-500"></textarea>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="create_is_active" value="1" checked class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                    <label for="create_is_active" class="text-xs text-slate-700 font-medium">Ruangan Siap Digunakan (Aktif)</label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button @click="createModalOpen = false" type="button" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 rounded-xl shadow-xs">Simpan Kamar Operasi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div x-show="editModalOpen" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 flex items-center justify-center p-4" style="display: none;" x-cloak>
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4" @click.away="editModalOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-slate-900">Ubah Data Kamar Operasi</h3>
                <button @click="editModalOpen = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form :action="'{{ url('admin/operating-rooms') }}/' + editData.id" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Ruangan *</label>
                        <input type="text" name="code" x-model="editData.code" required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 font-mono uppercase focus:ring-2 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe Ruangan *</label>
                        <select name="room_type" x-model="editData.room_type" required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 focus:ring-2 focus:ring-teal-500">
                            <option value="GENERAL">General / Umum</option>
                            <option value="MAJOR">Major Surgery</option>
                            <option value="MINOR">Minor Surgery</option>
                            <option value="EMERGENCY">Emergency / Cito</option>
                            <option value="CARDIAC">Bedah Jantung</option>
                            <option value="ORTHOPEDIC">Bedah Tulang</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kamar Operasi *</label>
                    <input type="text" name="name" x-model="editData.name" required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi Gedung / Lantai</label>
                    <input type="text" name="location" x-model="editData.location" class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Peralatan & Fasilitas Ruang</label>
                    <textarea name="equipment_notes" x-model="editData.equipment_notes" rows="3" class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 focus:ring-2 focus:ring-teal-500"></textarea>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="edit_is_active" value="1" :checked="editData.is_active" class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                    <label for="edit_is_active" class="text-xs text-slate-700 font-medium">Ruangan Siap Digunakan (Aktif)</label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button @click="editModalOpen = false" type="button" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 rounded-xl shadow-xs">Perbarui Kamar Operasi</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
