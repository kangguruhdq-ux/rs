@extends('layouts.portal')

@section('title', 'Edit Jadwal Praktik Dokter')
@section('page-title', 'Edit Jadwal Praktik')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">
    <div>
        <a href="{{ route('admin.schedules.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Jadwal
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        {{-- Compact Action Header --}}
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50/60">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Perbarui Jadwal Praktik: {{ $schedule->doctor->full_name }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">Ubah hari, jam, atau kapasitas kuota harian dokter.</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('admin.schedules.index') }}" class="px-3.5 py-1.5 border border-slate-300 rounded-xl text-xs font-semibold text-slate-600 hover:bg-white transition-colors">
                    Batal
                </a>
                <button type="submit" form="schedule-edit-form" class="px-4 py-1.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan
                </button>
            </div>
        </div>

        @if($errors->any())
            <div class="m-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
                <strong class="font-bold block mb-1">Terjadi kesalahan validasi:</strong>
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="schedule-edit-form" method="POST" action="{{ route('admin.schedules.update', $schedule) }}" class="p-4 sm:p-5 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                <div class="sm:col-span-2">
                    <label for="doctor_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Pilih Dokter Spesialis <span class="text-red-500">*</span>
                    </label>
                    <select id="doctor_id" name="doctor_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        @foreach($doctors as $d)
                            <option value="{{ $d->id }}" {{ old('doctor_id', $schedule->doctor_id) == $d->id ? 'selected' : '' }}>{{ $d->full_name }} ({{ $d->specialization }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="clinic_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Pilih Poliklinik Penempatan <span class="text-red-500">*</span>
                    </label>
                    <select id="clinic_id" name="clinic_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        @foreach($clinics as $c)
                            <option value="{{ $c->id }}" {{ old('clinic_id', $schedule->clinic_id) == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->code }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="day_of_week" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Hari Praktik <span class="text-red-500">*</span>
                    </label>
                    <select id="day_of_week" name="day_of_week" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="1" {{ old('day_of_week', $schedule->day_of_week) == 1 ? 'selected' : '' }}>Senin</option>
                        <option value="2" {{ old('day_of_week', $schedule->day_of_week) == 2 ? 'selected' : '' }}>Selasa</option>
                        <option value="3" {{ old('day_of_week', $schedule->day_of_week) == 3 ? 'selected' : '' }}>Rabu</option>
                        <option value="4" {{ old('day_of_week', $schedule->day_of_week) == 4 ? 'selected' : '' }}>Kamis</option>
                        <option value="5" {{ old('day_of_week', $schedule->day_of_week) == 5 ? 'selected' : '' }}>Jumat</option>
                        <option value="6" {{ old('day_of_week', $schedule->day_of_week) == 6 ? 'selected' : '' }}>Sabtu</option>
                        <option value="0" {{ old('day_of_week', $schedule->day_of_week) == 0 ? 'selected' : '' }}>Minggu</option>
                    </select>
                </div>

                <div>
                    <label for="start_time" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Jam Mulai <span class="text-red-500">*</span>
                    </label>
                    <input type="time" id="start_time" name="start_time" value="{{ old('start_time', substr($schedule->start_time, 0, 5)) }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="end_time" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Jam Selesai <span class="text-red-500">*</span>
                    </label>
                    <input type="time" id="end_time" name="end_time" value="{{ old('end_time', substr($schedule->end_time, 0, 5)) }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="quota" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Kuota Pasien <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="quota" name="quota" value="{{ old('quota', $schedule->quota) }}" min="1" max="100" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="sm:col-span-2">
                    <label for="consultation_duration" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Durasi per Pasien (Menit) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="consultation_duration" name="consultation_duration" value="{{ old('consultation_duration', $schedule->consultation_duration) }}" min="5" max="120" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="sm:col-span-2 flex items-center pt-5">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $schedule->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                        <span class="text-xs font-semibold text-slate-700">Jadwal Praktik Aktif untuk Registrasi</span>
                    </label>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <a href="{{ route('admin.schedules.index') }}" class="px-3.5 py-1.5 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
