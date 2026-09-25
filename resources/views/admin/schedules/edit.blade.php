@extends('layouts.portal')

@section('title', 'Edit Jadwal Praktik Dokter')
@section('page-title', 'Edit Jadwal Praktik')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.schedules.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Jadwal
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-slate-100">
            <h2 class="text-xl font-bold text-slate-900">Perbarui Jadwal Praktik: {{ $schedule->doctor->full_name }}</h2>
            <p class="text-xs text-slate-500 mt-1">Ubah hari, jam, atau kapasitas kuota harian dokter.</p>
        </div>

        @if($errors->any())
            <div class="m-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <strong class="font-bold block mb-1">Terjadi kesalahan validasi:</strong>
                <ul class="list-disc pl-5 space-y-1 text-xs">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.schedules.update', $schedule) }}" class="p-6 sm:p-8 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="doctor_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Pilih Dokter <span class="text-red-500">*</span>
                </label>
                <select id="doctor_id" name="doctor_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                    @foreach($doctors as $d)
                        <option value="{{ $d->id }}" {{ old('doctor_id', $schedule->doctor_id) == $d->id ? 'selected' : '' }}>{{ $d->full_name }} ({{ $d->specialization }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="clinic_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Pilih Poliklinik <span class="text-red-500">*</span>
                </label>
                <select id="clinic_id" name="clinic_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                    @foreach($clinics as $c)
                        <option value="{{ $c->id }}" {{ old('clinic_id', $schedule->clinic_id) == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->code }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="day_of_week" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Hari Praktik <span class="text-red-500">*</span>
                </label>
                <select id="day_of_week" name="day_of_week" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                    <option value="1" {{ old('day_of_week', $schedule->day_of_week) == 1 ? 'selected' : '' }}>Senin</option>
                    <option value="2" {{ old('day_of_week', $schedule->day_of_week) == 2 ? 'selected' : '' }}>Selasa</option>
                    <option value="3" {{ old('day_of_week', $schedule->day_of_week) == 3 ? 'selected' : '' }}>Rabu</option>
                    <option value="4" {{ old('day_of_week', $schedule->day_of_week) == 4 ? 'selected' : '' }}>Kamis</option>
                    <option value="5" {{ old('day_of_week', $schedule->day_of_week) == 5 ? 'selected' : '' }}>Jumat</option>
                    <option value="6" {{ old('day_of_week', $schedule->day_of_week) == 6 ? 'selected' : '' }}>Sabtu</option>
                    <option value="0" {{ old('day_of_week', $schedule->day_of_week) == 0 ? 'selected' : '' }}>Minggu</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="start_time" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Jam Mulai <span class="text-red-500">*</span>
                    </label>
                    <input type="time" id="start_time" name="start_time" value="{{ old('start_time', substr($schedule->start_time, 0, 5)) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="end_time" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Jam Selesai <span class="text-red-500">*</span>
                    </label>
                    <input type="time" id="end_time" name="end_time" value="{{ old('end_time', substr($schedule->end_time, 0, 5)) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="consultation_duration" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Durasi / Pasien (Menit) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="consultation_duration" name="consultation_duration" value="{{ old('consultation_duration', $schedule->consultation_duration) }}" min="5" max="120" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="quota" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Kuota Pasien <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="quota" name="quota" value="{{ old('quota', $schedule->quota) }}" min="1" max="100" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>
            </div>

            <div>
                <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Status Jadwal <span class="text-red-500">*</span>
                </label>
                <select id="status" name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                    <option value="ACTIVE" {{ old('status', $schedule->status) == 'ACTIVE' ? 'selected' : '' }}>ACTIVE (Aktif Buka)</option>
                    <option value="INACTIVE" {{ old('status', $schedule->status) == 'INACTIVE' ? 'selected' : '' }}>INACTIVE (Tutup Sementara)</option>
                </select>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.schedules.index') }}" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
