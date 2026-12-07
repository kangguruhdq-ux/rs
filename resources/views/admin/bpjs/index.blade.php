@extends('layouts.portal')

@section('title', 'Bridging BPJS Kesehatan & V-Claim')
@section('page-title', 'Integrasi BPJS Kesehatan')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Bridging BPJS Kesehatan & V-Claim</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola verifikasi kepesertaan NIK/BPJS, penerbitan SEP (Surat Eligibilitas Peserta), dan sinkronisasi kuota Mobile JKN.</p>
        </div>
        <div class="flex items-center gap-3">
            <form action="{{ route('admin.bpjs.sync') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition shadow-xs inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Sinkronkan Kuota Mobile JKN
                </button>
            </form>
        </div>
    </div>

    <!-- Live Bridging Status Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">V-Claim Web Service</span>
                <span class="text-xs font-black text-slate-900 mt-0.5 block">BPJS TrustMark v2.1</span>
                <span class="text-[10px] text-emerald-600 font-semibold flex items-center gap-1 mt-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                    Terhubung (Latency: 28ms)
                </span>
            </div>
            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Antrean Online Mobile JKN</span>
                <span class="text-xs font-black text-slate-900 mt-0.5 block">Sinkronisasi Terjadwal</span>
                <span class="text-[10px] text-teal-600 font-semibold flex items-center gap-1 mt-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                    Aktif (Otomatis per 15 Menit)
                </span>
            </div>
            <div class="w-9 h-9 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Klaim & Verifikasi SEP</span>
                <span class="text-xs font-black text-slate-900 mt-0.5 block">Direct Faskes Rujukan</span>
                <span class="text-[10px] text-blue-600 font-semibold flex items-center gap-1 mt-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                    Mode Siap Terbit (Cashless)
                </span>
            </div>
            <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Sync Result Banner (If applicable) -->
    @if(isset($syncResult))
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 text-xs text-emerald-900 space-y-2">
            <div class="font-bold flex items-center gap-2 text-emerald-800">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ $syncResult['message'] }} ({{ $syncResult['total_poliklinik'] }} Poliklinik Terhubung)</span>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-[11px] pt-1">
                @foreach($syncResult['synced_clinics'] as $sc)
                    <div class="bg-white p-2 rounded-lg border border-emerald-100 flex items-center justify-between">
                        <span class="font-semibold">{{ $sc['namapoli'] }}</span>
                        <span class="text-emerald-700 font-mono font-bold">{{ $sc['jumlah_jadwal'] }} Sesi</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left: Tool Cek Kepesertaan NIK / No BPJS -->
        <div class="lg:col-span-6 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">1. Cek Peserta</span>
                    <h2 class="text-sm font-bold text-slate-900">Validasi NIK / No. Kartu BPJS Kesehatan</h2>
                </div>

                <form action="{{ route('admin.bpjs.index') }}" method="GET" class="space-y-3">
                    <div>
                        <label for="identifier" class="block text-xs font-semibold text-slate-700 mb-1">
                            Masukkan NIK KTP (16 Digit) atau Nomor Kartu BPJS (13 Digit):
                        </label>
                        <div class="flex gap-2">
                            <input type="text" id="identifier" name="identifier" value="{{ request('identifier') }}" placeholder="Cth: 3171012345670001 atau 0001234567890" required
                                   class="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                            <button type="submit" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition">
                                Cek BPJS
                            </button>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Sistem melakukan pencarian langsung ke database kepesertaan BPJS.</p>
                    </div>
                </form>

                @if(isset($checkResult) && $checkResult['status'] === 'success')
                    @php $p = $checkResult['data']; @endphp
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3 mt-4">
                        <div class="text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-lg flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>{{ $checkResult['message'] }}</span>
                        </div>
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <div>
                                <span class="text-sm font-black text-slate-900 block">{{ $p['nama'] }}</span>
                                <span class="text-xs font-mono text-slate-500">No. BPJS: <strong>{{ $p['noKartu'] }}</strong> | NIK: {{ $p['nik'] }}</span>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                {{ $p['statusPeserta']['keterangan'] }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Hak Kelas Perawatan:</span>
                                <strong class="text-slate-800 font-mono">{{ $p['hakKelas']['keterangan'] }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Faskes Tingkat 1 (FKTP):</span>
                                <strong class="text-slate-800">{{ $p['provUmum']['nmProvider'] }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Jenis Peserta:</span>
                                <span class="text-slate-700 text-[11px]">{{ $p['jenisPeserta']['keterangan'] }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Tanggal Lahir / Umur:</span>
                                <span class="text-slate-700 font-mono">{{ $p['tglLahir'] }} ({{ $p['umur'] }})</span>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-slate-200 text-right">
                            <button type="button" 
                                    onclick="document.getElementById('sep_no_kartu').value = '{{ $p['noKartu'] }}'; document.getElementById('sep_nama').value = '{{ $p['nama'] }}'; document.getElementById('sep_faskes').value = '{{ $p['provUmum']['nmProvider'] }}';"
                                    class="text-xs text-teal-700 hover:text-teal-800 font-bold inline-flex items-center gap-1">
                                Salin ke Form Penerbitan SEP &darr;
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right: Tool Penerbitan SEP (Surat Eligibilitas Peserta) -->
        <div class="lg:col-span-6 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-teal-100 text-teal-800">2. Penerbitan SEP</span>
                    <h2 class="text-sm font-bold text-slate-900">Form Terbit SEP (Surat Eligibilitas Peserta)</h2>
                </div>

                <form action="{{ route('admin.bpjs.sep') }}" method="POST" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="sep_no_kartu" class="block text-[11px] font-semibold text-slate-700 mb-1">Nomor Kartu BPJS *</label>
                            <input type="text" id="sep_no_kartu" name="no_kartu" required value="{{ old('no_kartu') }}" placeholder="0001234567890" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                        </div>
                        <div>
                            <label for="sep_nama" class="block text-[11px] font-semibold text-slate-700 mb-1">Nama Pasien *</label>
                            <input type="text" id="sep_nama" name="nama_peserta" required value="{{ old('nama_peserta') }}" placeholder="Nama Lengkap Pasien" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="jenis_pelayanan" class="block text-[11px] font-semibold text-slate-700 mb-1">Jenis Pelayanan *</label>
                            <select id="jenis_pelayanan" name="jenis_pelayanan" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                                <option value="Rawat Jalan">1. Rawat Jalan (Poliklinik)</option>
                                <option value="Rawat Inap">2. Rawat Inap (Admisi Bed)</option>
                                <option value="Gawat Darurat (IGD)">3. IGD Kedaruratan 24 Jam</option>
                            </select>
                        </div>
                        <div>
                            <label for="poli" class="block text-[11px] font-semibold text-slate-700 mb-1">Poliklinik Tujuan *</label>
                            <select id="poli" name="poli" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                                @foreach($clinics as $c)
                                    <option value="{{ $c->name }}">{{ $c->name }} ({{ $c->code }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="diagnosa" class="block text-[11px] font-semibold text-slate-700 mb-1">Diagnosa ICD-10 Rujukan *</label>
                            <input type="text" id="diagnosa" name="diagnosa" required value="{{ old('diagnosa', 'I10 - Essential (primary) hypertension') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                        </div>
                        <div>
                            <label for="sep_faskes" class="block text-[11px] font-semibold text-slate-700 mb-1">Faskes Perujuk (FKTP)</label>
                            <input type="text" id="sep_faskes" name="faskes_perujuk" value="{{ old('faskes_perujuk', 'Puskesmas Gambir') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                        </div>
                    </div>

                    <div>
                        <label for="catatan" class="block text-[11px] font-semibold text-slate-700 mb-1">Catatan Tambahan Petugas</label>
                        <input type="text" id="catatan" name="catatan" value="{{ old('catatan', 'Peserta terdaftar secara sah sesuai rujukan FKTP') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-xs transition">
                        Terbitkan SEP Bridging V-Claim &rarr;
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Cetak Hasil SEP (Jika Baru Diterbitkan) -->
    @if(isset($sepResult))
        <div class="bg-white rounded-2xl border-2 border-teal-500/80 p-6 shadow-lg space-y-4">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-teal-700 text-white font-black flex items-center justify-center text-sm">
                        SEP
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">SURAT ELIGIBILITAS PESERTA (SEP) - BPJS KESEHATAN</h3>
                        <p class="text-[11px] font-mono text-slate-500">Nomor: <strong class="text-teal-700">{{ $sepResult['noSep'] }}</strong> | Tgl: {{ $sepResult['tglSep'] }}</p>
                    </div>
                </div>
                <button type="button" onclick="window.print()" class="px-3.5 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Cetak Bukti SEP
                </button>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-xs">
                <div>
                    <span class="text-slate-400 block text-[10px]">No. Kartu BPJS:</span>
                    <strong class="font-mono text-slate-800">{{ $sepResult['noKartu'] }}</strong>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px]">Nama Peserta:</span>
                    <strong class="text-slate-800">{{ $sepResult['nama'] }}</strong>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px]">Jenis Pelayanan:</span>
                    <strong class="text-slate-800">{{ $sepResult['jnsPelayanan'] }}</strong>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px]">Poli Tujuan:</span>
                    <strong class="text-slate-800">{{ $sepResult['poli'] }}</strong>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px]">Diagnosa Awal:</span>
                    <span class="text-slate-800 font-semibold">{{ $sepResult['diagnosa'] }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px]">Faskes Perujuk:</span>
                    <span class="text-slate-800">{{ $sepResult['faskesPerujuk'] }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px]">No. Rujukan:</span>
                    <span class="font-mono text-slate-800">{{ $sepResult['noRujukan'] }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px]">Catatan:</span>
                    <span class="text-slate-800">{{ $sepResult['catatan'] }}</span>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
