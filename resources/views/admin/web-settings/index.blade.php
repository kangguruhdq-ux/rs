@extends('layouts.portal')

@section('title', 'Manajemen Foto & Website')
@section('page-title', 'Pengaturan Website & Seluruh Foto')

@section('content')
<div class="max-w-6xl mx-auto space-y-6" x-data="{
    activeTab: '{{ $activeTab ?? 'hero' }}',
    showAddSlideModal: false,
    editSlideModal: false,
    editingSlide: { id: null, title: '', tag: '', badge: '', description: '', button_text: '', button_url: '', sort_order: 1, is_active: true, image_url: '' },
    showAddFacilityModal: false,
    editFacilityModal: false,
    editingFacility: { id: null, name: '', location: '', description: '', sort_order: 0, is_active: true, photo_url: '' },
    openEditSlide(slide) {
        this.editingSlide = { ...slide };
        this.editSlideModal = true;
    },
    openEditFacility(fac) {
        this.editingFacility = { ...fac };
        this.editFacilityModal = true;
    }
}">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Manajemen Website & Seluruh Foto RS</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola identitas, logo, favicon, slider beranda (tambah/edit/hapus), fasilitas medis, IGD, layanan unggulan, dan sejarah rumah sakit.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" target="_blank" class="px-3.5 py-2 border border-slate-300 text-slate-700 bg-white hover:bg-slate-50 rounded-xl text-xs font-semibold inline-flex items-center gap-1.5 shadow-2xs">
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Lihat Website Utama
            </a>
        </div>
    </div>

    <!-- Tab Bar -->
    <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-2">
        <button type="button" @click="activeTab = 'hero'"
                class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2"
                :class="activeTab === 'hero' ? 'bg-teal-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Foto Slider Hero ({{ count($heroSlides) }} Slide)
        </button>

        <button type="button" @click="activeTab = 'special_pages'"
                class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2"
                :class="activeTab === 'special_pages' ? 'bg-teal-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            Foto Fasilitas & Gedung RS
        </button>

        <button type="button" @click="activeTab = 'branding'"
                class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2"
                :class="activeTab === 'branding' ? 'bg-teal-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
            Logo & Identitas RS
        </button>

        <button type="button" @click="activeTab = 'contact'"
                class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2"
                :class="activeTab === 'contact' ? 'bg-teal-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            Kontak & Kedaruratan
        </button>

        <button type="button" @click="activeTab = 'profile'"
                class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2"
                :class="activeTab === 'profile' ? 'bg-teal-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            Sejarah, Visi Misi & Jam Besuk
        </button>
    </div>

    <!-- ========================================================================= -->
    <!-- TAB 1: HERO SLIDER (CRUD PENUH: TAMBAH, EDIT, HAPUS, TOGGLE AKTIF)       -->
    <!-- ========================================================================= -->
    <div x-show="activeTab === 'hero'" class="space-y-6">
        <div class="bg-teal-50 border border-teal-200 rounded-2xl p-4 text-xs text-teal-900 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-teal-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <strong class="font-bold block">Manajemen Slider Beranda (Carousel Penuh):</strong>
                    Seluruh slide di bawah ini tayang secara berputar di halaman beranda utama. Anda dapat menambah slide baru tanpa batas, mengganti foto resolusi tinggi, memperbarui caption, mengatur urutan tampil, atau menghapus slide yang tidak diperlukan.
                </div>
            </div>
            <button type="button" @click="showAddSlideModal = true" class="px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-sm inline-flex items-center gap-2 shrink-0 transition-transform active:scale-95">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Slide Hero Baru
            </button>
        </div>

        <!-- Grid of Hero Slides -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($heroSlides as $slide)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col justify-between transition-all hover:border-teal-200 hover:shadow-md">
                    <div>
                        <!-- Header Card with Order & Actions -->
                        <div class="p-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-mono font-bold bg-slate-900 text-white">#{{ $slide->sort_order }}</span>
                                @if($slide->is_active)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif Tayang
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-700">
                                        Non-Aktif
                                    </span>
                                @endif
                            </div>
                            <div class="flex items-center gap-1">
                                <!-- Toggle Status Form -->
                                <form method="POST" action="{{ route('admin.hero-slides.toggle', $slide) }}">
                                    @csrf
                                    <button type="submit" title="{{ $slide->is_active ? 'Nonaktifkan slide' : 'Aktifkan slide' }}" class="p-1.5 rounded-lg text-slate-500 hover:bg-slate-200 text-xs transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                    </button>
                                </form>
                                <!-- Edit Button -->
                                <button type="button" @click="openEditSlide({{ json_encode([
                                    'id' => $slide->id,
                                    'title' => $slide->title,
                                    'tag' => $slide->tag,
                                    'badge' => $slide->badge,
                                    'description' => $slide->description,
                                    'button_text' => $slide->button_text,
                                    'button_url' => $slide->button_url,
                                    'sort_order' => $slide->sort_order,
                                    'is_active' => $slide->is_active,
                                    'image_url' => $slide->image_url,
                                ]) }})" class="p-1.5 rounded-lg text-teal-600 hover:bg-teal-50 text-xs transition-colors font-semibold inline-flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    Edit
                                </button>
                                <!-- Delete Form -->
                                <form method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus slide ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50 text-xs transition-colors font-semibold inline-flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Image Display -->
                        <div class="h-48 w-full bg-slate-900 relative overflow-hidden">
                            <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
                            <div class="absolute bottom-3 left-3 right-3 text-white">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/80 backdrop-blur-xs">{{ $slide->tag }}</span>
                            </div>
                        </div>

                        <!-- Content Details -->
                        <div class="p-5 space-y-3">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">{{ $slide->badge }}</span>
                                <h3 class="text-sm font-bold text-slate-900 leading-snug mt-0.5">{{ $slide->title }}</h3>
                            </div>
                            <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">{{ $slide->description }}</p>
                        </div>
                    </div>

                    <!-- Footer with CTA Link -->
                    <div class="px-5 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                        <span>Tombol: <strong class="text-slate-700">{{ $slide->button_text ?? '-' }}</strong></span>
                        <span class="font-mono text-[10px] text-teal-700 bg-teal-50 px-2 py-0.5 rounded">{{ $slide->button_url ?? '-' }}</span>
                    </div>
                </div>
            @empty
                <div class="col-span-2 text-center py-12 bg-white rounded-2xl border border-dashed border-slate-300">
                    <p class="text-xs text-slate-500">Belum ada slide hero. Klik tombol di atas untuk menambah slide baru.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- General Settings Form (Wraps Tab 2, 3, 4, 5) -->
    <form method="POST" action="{{ route('admin.web-settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <input type="hidden" name="active_tab" :value="activeTab">

        <!-- ========================================================================= -->
        <!-- TAB 2: FOTO FASILITAS, GEDUNG & LAYANAN KHUSUS (CRUD FASILITAS + LANDMARK)-->
        <!-- ========================================================================= -->
        <div x-show="activeTab === 'special_pages'" class="space-y-8">
            <!-- PART A: CRUD FASILITAS & SARANA MEDIS RS -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Galeri Fasilitas & Sarana Medis Rumah Sakit</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Daftar sarana fisik, laboratorium, rawat inap, kamar bedah, dan fasilitas publik yang tayang di halaman Fasilitas RS.</p>
                    </div>
                    <button type="button" @click="showAddFacilityModal = true" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-xs inline-flex items-center gap-2 shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tambah Foto Fasilitas Baru
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
                    @forelse($facilities as $fac)
                        <div class="border border-slate-200 rounded-xl overflow-hidden shadow-2xs flex flex-col justify-between bg-slate-50/50">
                            <div>
                                <div class="h-36 w-full bg-slate-200 relative overflow-hidden">
                                    <img src="{{ $fac->photo_url }}" alt="{{ $fac->name }}" class="w-full h-full object-cover">
                                    <span class="absolute top-2 right-2 text-[10px] font-bold px-2 py-0.5 rounded bg-slate-900/80 text-white backdrop-blur-xs">
                                        {{ $fac->location ?? 'Gedung RS' }}
                                    </span>
                                </div>
                                <div class="p-3.5 space-y-1">
                                    <h4 class="text-xs font-bold text-slate-900 leading-snug">{{ $fac->name }}</h4>
                                    <p class="text-[11px] text-slate-600 line-clamp-2 leading-relaxed">{{ $fac->description }}</p>
                                </div>
                            </div>
                            <div class="p-3 bg-white border-t border-slate-100 flex items-center justify-between">
                                <span class="text-[10px] font-mono text-slate-400">Urutan: {{ $fac->sort_order }}</span>
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="openEditFacility({{ json_encode([
                                        'id' => $fac->id,
                                        'name' => $fac->name,
                                        'location' => $fac->location,
                                        'description' => $fac->description,
                                        'sort_order' => $fac->sort_order,
                                        'is_active' => $fac->is_active,
                                        'photo_url' => $fac->photo_url,
                                    ]) }})" class="text-[11px] font-bold text-teal-600 hover:text-teal-700">Edit</button>
                                    <span class="text-slate-300">|</span>
                                    <button type="button" @click="if(confirm('Hapus fasilitas ini?')) { document.getElementById('del-fac-{{ $fac->id }}').submit(); }" class="text-[11px] font-bold text-rose-600 hover:text-rose-700">Hapus</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-3 text-center py-8 text-xs text-slate-500">
                            Belum ada foto fasilitas medis. Silakan klik tombol "+ Tambah Foto Fasilitas Baru" di atas.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- PART B: FOTO KHUSUS LANDMARK RS & LAYANAN UNGGULAN -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-6">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Foto Landmark Khusus & Layanan Unggulan RS</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Foto gedung eksterior utama, IGD 24 Jam, observasi ambulans, Cath Lab Jantung, Stroke Center, Sejarah RS, dan Pimpinan RS.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                    <!-- 1. Foto Gedung Eksterior RS -->
                    <div class="p-4 rounded-xl border border-slate-200 space-y-3" x-data="{ extPreview: null }">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-900">Fasad Gedung Rumah Sakit</span>
                            <span class="text-[10px] text-slate-400">Beranda & Tentang Kami</span>
                        </div>
                        <div class="h-36 w-full rounded-xl bg-slate-100 border border-slate-200 overflow-hidden relative shadow-inner">
                            <template x-if="extPreview">
                                <img :src="extPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!extPreview">
                                <img src="{{ \App\Models\Setting::getExteriorImageUrl() }}" alt="Gedung RS" class="w-full h-full object-cover">
                            </template>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <input type="file" name="exterior_image" accept="image/*"
                                   @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { extPreview = e.target.result; }; reader.readAsDataURL(file); }"
                                   class="block w-full text-[11px] text-slate-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                            @if(!empty($settings['hospital_exterior_image']))
                                <label class="inline-flex items-center gap-1 text-[11px] text-rose-600 cursor-pointer shrink-0">
                                    <input type="checkbox" name="remove_exterior_image" value="1" class="rounded text-rose-600">
                                    <span>Reset</span>
                                </label>
                            @endif
                        </div>
                    </div>

                    <!-- 2. Foto Utama Layanan IGD 24 Jam -->
                    <div class="p-4 rounded-xl border border-slate-200 space-y-3" x-data="{ emgPreview: null }">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-900">Foto Utama IGD 24 Jam</span>
                            <span class="text-[10px] text-rose-600 font-bold">Halaman IGD</span>
                        </div>
                        <div class="h-36 w-full rounded-xl bg-slate-100 border border-slate-200 overflow-hidden relative shadow-inner">
                            <template x-if="emgPreview">
                                <img :src="emgPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!emgPreview">
                                <img src="{{ \App\Models\Setting::getEmergencyHeroImageUrl() }}" alt="IGD 24 Jam" class="w-full h-full object-cover">
                            </template>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <input type="file" name="emergency_hero_image" accept="image/*"
                                   @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { emgPreview = e.target.result; }; reader.readAsDataURL(file); }"
                                   class="block w-full text-[11px] text-slate-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100">
                            @if(!empty($settings['emergency_hero_image']))
                                <label class="inline-flex items-center gap-1 text-[11px] text-rose-600 cursor-pointer shrink-0">
                                    <input type="checkbox" name="remove_emergency_hero_image" value="1" class="rounded text-rose-600">
                                    <span>Reset</span>
                                </label>
                            @endif
                        </div>
                    </div>

                    <!-- 3. Foto Ruang Rawat / Observasi IGD -->
                    <div class="p-4 rounded-xl border border-slate-200 space-y-3" x-data="{ emgFacPreview: null }">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-900">Foto Observasi / Ambulans IGD</span>
                            <span class="text-[10px] text-rose-600 font-bold">Halaman IGD (Bawah)</span>
                        </div>
                        <div class="h-36 w-full rounded-xl bg-slate-100 border border-slate-200 overflow-hidden relative shadow-inner">
                            <template x-if="emgFacPreview">
                                <img :src="emgFacPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!emgFacPreview">
                                <img src="{{ \App\Models\Setting::getEmergencyFacilityImageUrl() }}" alt="Observasi IGD" class="w-full h-full object-cover">
                            </template>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <input type="file" name="emergency_facility_image" accept="image/*"
                                   @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { emgFacPreview = e.target.result; }; reader.readAsDataURL(file); }"
                                   class="block w-full text-[11px] text-slate-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100">
                            @if(!empty($settings['emergency_facility_image']))
                                <label class="inline-flex items-center gap-1 text-[11px] text-rose-600 cursor-pointer shrink-0">
                                    <input type="checkbox" name="remove_emergency_facility_image" value="1" class="rounded text-rose-600">
                                    <span>Reset</span>
                                </label>
                            @endif
                        </div>
                    </div>

                    <!-- 4. Foto Cath Lab Kardiologi (Jantung) -->
                    <div class="p-4 rounded-xl border border-slate-200 space-y-3" x-data="{ cardioPreview: null }">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-900">Foto Cath Lab Kardiologi (Jantung)</span>
                            <span class="text-[10px] text-teal-600 font-bold">Layanan Unggulan</span>
                        </div>
                        <div class="h-36 w-full rounded-xl bg-slate-100 border border-slate-200 overflow-hidden relative shadow-inner">
                            <template x-if="cardioPreview">
                                <img :src="cardioPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!cardioPreview">
                                <img src="{{ \App\Models\Setting::getCardiologyImageUrl() }}" alt="Cath Lab Kardiologi" class="w-full h-full object-cover">
                            </template>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <input type="file" name="cardiology_image" accept="image/*"
                                   @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { cardioPreview = e.target.result; }; reader.readAsDataURL(file); }"
                                   class="block w-full text-[11px] text-slate-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                            @if(!empty($settings['cardiology_image']))
                                <label class="inline-flex items-center gap-1 text-[11px] text-rose-600 cursor-pointer shrink-0">
                                    <input type="checkbox" name="remove_cardiology_image" value="1" class="rounded text-rose-600">
                                    <span>Reset</span>
                                </label>
                            @endif
                        </div>
                    </div>

                    <!-- 5. Foto Stroke Center & Neuro -->
                    <div class="p-4 rounded-xl border border-slate-200 space-y-3" x-data="{ strokePreview: null }">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-900">Foto Stroke Center & Neuro</span>
                            <span class="text-[10px] text-blue-600 font-bold">Layanan Unggulan</span>
                        </div>
                        <div class="h-36 w-full rounded-xl bg-slate-100 border border-slate-200 overflow-hidden relative shadow-inner">
                            <template x-if="strokePreview">
                                <img :src="strokePreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!strokePreview">
                                <img src="{{ \App\Models\Setting::getStrokeImageUrl() }}" alt="Stroke Center" class="w-full h-full object-cover">
                            </template>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <input type="file" name="stroke_image" accept="image/*"
                                   @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { strokePreview = e.target.result; }; reader.readAsDataURL(file); }"
                                   class="block w-full text-[11px] text-slate-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            @if(!empty($settings['stroke_image']))
                                <label class="inline-flex items-center gap-1 text-[11px] text-rose-600 cursor-pointer shrink-0">
                                    <input type="checkbox" name="remove_stroke_image" value="1" class="rounded text-rose-600">
                                    <span>Reset</span>
                                </label>
                            @endif
                        </div>
                    </div>

                    <!-- 6. Foto Gedung Khusus Halaman Sejarah RS -->
                    <div class="p-4 rounded-xl border border-slate-200 space-y-3" x-data="{ histPreview: null }">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-900">Foto Gedung Halaman Sejarah</span>
                            <span class="text-[10px] text-amber-600 font-bold">Halaman Sejarah RS</span>
                        </div>
                        <div class="h-36 w-full rounded-xl bg-slate-100 border border-slate-200 overflow-hidden relative shadow-inner">
                            <template x-if="histPreview">
                                <img :src="histPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!histPreview">
                                <img src="{{ \App\Models\Setting::getHistoryImageUrl() }}" alt="Foto Sejarah RS" class="w-full h-full object-cover">
                            </template>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <input type="file" name="history_image" accept="image/*"
                                   @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { histPreview = e.target.result; }; reader.readAsDataURL(file); }"
                                   class="block w-full text-[11px] text-slate-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                            @if(!empty($settings['hospital_history_image']))
                                <label class="inline-flex items-center gap-1 text-[11px] text-rose-600 cursor-pointer shrink-0">
                                    <input type="checkbox" name="remove_history_image" value="1" class="rounded text-rose-600">
                                    <span>Reset</span>
                                </label>
                            @endif
                        </div>
                    </div>

                    <!-- 7. Foto Direktur / Pimpinan RS -->
                    <div class="p-4 rounded-xl border border-slate-200 space-y-3" x-data="{ dirPreview: null }">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-900">Foto Direktur / Pimpinan RS</span>
                            <span class="text-[10px] text-slate-400">Sejarah & Sambutan</span>
                        </div>
                        <div class="h-36 w-full rounded-xl bg-slate-100 border border-slate-200 overflow-hidden relative shadow-inner">
                            <template x-if="dirPreview">
                                <img :src="dirPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!dirPreview">
                                <img src="{{ \App\Models\Setting::getDirectorImageUrl() }}" alt="Direktur RS" class="w-full h-full object-cover">
                            </template>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <input type="file" name="director_image" accept="image/*"
                                   @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { dirPreview = e.target.result; }; reader.readAsDataURL(file); }"
                                   class="block w-full text-[11px] text-slate-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                            @if(!empty($settings['hospital_director_image']))
                                <label class="inline-flex items-center gap-1 text-[11px] text-rose-600 cursor-pointer shrink-0">
                                    <input type="checkbox" name="remove_director_image" value="1" class="rounded text-rose-600">
                                    <span>Reset</span>
                                </label>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Info Direktur Tambahan -->
                <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Direktur Utama</label>
                        <input type="text" name="hospital_director_name" value="{{ old('hospital_director_name', $settings['hospital_director_name'] ?? 'dr. Budi Setiawan, Sp.B, MARS') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jabatan Resmi</label>
                        <input type="text" name="hospital_director_title" value="{{ old('hospital_director_title', $settings['hospital_director_title'] ?? 'Direktur Utama NEOS HOSPITAL') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kutipan Sambutan Direktur</label>
                        <textarea name="hospital_director_quote" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">{{ old('hospital_director_quote', $settings['hospital_director_quote'] ?? 'Keselamatan pasien dan kesembuhan paripurna adalah amanah kemanusiaan tertinggi yang kami jaga sepenuh hati.') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- TAB 3: LOGO & IDENTITAS BRANDING                                          -->
        <!-- ========================================================================= -->
        <div x-show="activeTab === 'branding'" class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-6">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Identitas, Logo & Favicon Browser</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Logo pada navbar, footer, cetak SEP BPJS, rekam medis, dan favicon tab browser.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Rumah Sakit <span class="text-red-500">*</span></label>
                        <input type="text" name="hospital_name" value="{{ old('hospital_name', $settings['hospital_name'] ?? 'NEOS HOSPITAL') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tagline / Semboyan Pelayanan</label>
                        <input type="text" name="hospital_tagline" value="{{ old('hospital_tagline', $settings['hospital_tagline'] ?? 'Pelayanan Kesehatan Paripurna, Modern, dan Berkeadaban') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Warna Aksen Primer</label>
                        <div class="flex items-center gap-3">
                            <input type="color" value="{{ old('primary_color', $settings['primary_color'] ?? '#0d9488') }}" oninput="document.getElementById('primary_color_input').value = this.value" class="w-10 h-10 rounded-lg cursor-pointer border border-slate-300 p-1">
                            <input type="text" id="primary_color_input" name="primary_color" value="{{ old('primary_color', $settings['primary_color'] ?? '#0d9488') }}" required class="w-32 px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tarif Konsultasi Dasar (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="default_consultation_fee" value="{{ old('default_consultation_fee', $settings['default_consultation_fee'] ?? 150000) }}" min="0" step="1000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Singkat Profil RS</label>
                        <textarea name="hospital_description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs">{{ old('hospital_description', $settings['hospital_description'] ?? 'NEOS HOSPITAL adalah institusi pelayanan kesehatan rujukan utama yang menyediakan spektrum pelayanan medis rawat jalan terintegrasi, rawat inap berstandar KARS, IGD 24 jam responsif, laboratorium terakreditasi, dan instalasi farmasi presisi.') }}</textarea>
                    </div>
                </div>

                <!-- Logo & Favicon Upload -->
                <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Logo Resmi -->
                    <div x-data="{ logoPreview: null }" class="p-4 rounded-xl border border-slate-200 space-y-3">
                        <label class="block text-xs font-bold text-slate-700">Logo Resmi Rumah Sakit</label>
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center p-2 shrink-0">
                                <template x-if="logoPreview">
                                    <img :src="logoPreview" class="max-h-full max-w-full object-contain">
                                </template>
                                <template x-if="!logoPreview">
                                    @if(\App\Models\Setting::getLogoUrl())
                                        <img src="{{ \App\Models\Setting::getLogoUrl() }}" alt="Logo" class="max-h-full max-w-full object-contain">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-teal-700 text-white flex items-center justify-center">
                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                        </div>
                                    @endif
                                </template>
                            </div>
                            <div class="flex-1 space-y-1">
                                <input type="file" name="logo" accept="image/png,image/jpeg,image/webp,image/svg+xml"
                                       @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { logoPreview = e.target.result; }; reader.readAsDataURL(file); }"
                                       class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                                <p class="text-[10px] text-slate-400">PNG transparan, SVG, atau JPG.</p>
                                @if(!empty($settings['hospital_logo']))
                                    <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer pt-1">
                                        <input type="checkbox" name="remove_logo" value="1" class="rounded text-rose-600">
                                        <span class="text-[11px]">Hapus logo (Gunakan default)</span>
                                    </label>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Favicon Tab Browser -->
                    <div x-data="{ favPreview: null }" class="p-4 rounded-xl border border-slate-200 space-y-3">
                        <label class="block text-xs font-bold text-slate-700">Favicon Tab Browser</label>
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center p-2 shrink-0">
                                <template x-if="favPreview">
                                    <img :src="favPreview" class="max-h-full max-w-full object-contain">
                                </template>
                                <template x-if="!favPreview">
                                    @if(\App\Models\Setting::getFaviconUrl())
                                        <img src="{{ \App\Models\Setting::getFaviconUrl() }}" alt="Favicon" class="w-8 h-8 object-contain">
                                    @else
                                        <div class="w-8 h-8 rounded bg-teal-700 text-white flex items-center justify-center">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                        </div>
                                    @endif
                                </template>
                            </div>
                            <div class="flex-1 space-y-1">
                                <input type="file" name="favicon" accept="image/png,image/x-icon,image/svg+xml,image/webp"
                                       @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { favPreview = e.target.result; }; reader.readAsDataURL(file); }"
                                       class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                                <p class="text-[10px] text-slate-400">Ukuran 32x32 atau 64x64 px (PNG, ICO).</p>
                                @if(!empty($settings['hospital_favicon']))
                                    <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer pt-1">
                                        <input type="checkbox" name="remove_favicon" value="1" class="rounded text-rose-600">
                                        <span class="text-[11px]">Hapus favicon</span>
                                    </label>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- TAB 4: KONTAK & KEDARURATAN                                               -->
        <!-- ========================================================================= -->
        <div x-show="activeTab === 'contact'" class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Kontak, Alamat, Google Maps & Layanan Kedaruratan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Informasi saluran komunikasi resmi dan penjemputan ambulans.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-rose-700 mb-1">Hotline IGD 24 Jam <span class="text-red-500">*</span></label>
                        <input type="text" name="emergency_phone" value="{{ old('emergency_phone', $settings['emergency_phone'] ?? '(021) 555-0119') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-rose-300 font-mono text-xs font-bold text-rose-700">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp Ambulans & IGD</label>
                        <input type="text" name="emergency_whatsapp" value="{{ old('emergency_whatsapp', $settings['emergency_whatsapp'] ?? '081199990119') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono text-xs">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Telepon Sentral RS <span class="text-red-500">*</span></label>
                        <input type="text" name="hospital_phone" value="{{ old('hospital_phone', $settings['hospital_phone'] ?? '(021) 555-0100') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono text-xs">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp Informasi</label>
                        <input type="text" name="hospital_whatsapp" value="{{ old('hospital_whatsapp', $settings['hospital_whatsapp'] ?? '081288880100') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono text-xs">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Resmi <span class="text-red-500">*</span></label>
                        <input type="email" name="hospital_email" value="{{ old('hospital_email', $settings['hospital_email'] ?? 'info@neoshospital.com') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tautan Google Maps</label>
                        <input type="url" name="google_maps_url" value="{{ old('google_maps_url', $settings['google_maps_url'] ?? 'https://maps.google.com/?q=Jakarta') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap Rumah Sakit <span class="text-red-500">*</span></label>
                        <textarea name="hospital_address" rows="2" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs">{{ old('hospital_address', $settings['hospital_address'] ?? 'Jl. Merdeka Sehat No. 128, Jakarta Pusat, DKI Jakarta 10110') }}</textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Petunjuk Akses Masuk IGD</label>
                        <input type="text" name="emergency_location_note" value="{{ old('emergency_location_note', $settings['emergency_location_note'] ?? 'Akses langsung pintu timur melalui Jl. Layanan Darurat dengan ramp ambulans.') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs">
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- TAB 5: SEJARAH, VISI MISI & JAM BESUK                                     -->
        <!-- ========================================================================= -->
        <div x-show="activeTab === 'profile'" class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Sejarah RS, Visi, Misi & Jam Besuk Rawat Inap</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Konten halaman Sejarah dan pedoman kunjungan pasien.</p>
                </div>

                <div class="space-y-4 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Teks Sejarah Pendirian Rumah Sakit</label>
                        <textarea name="hospital_history" rows="4" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs leading-relaxed">{{ old('hospital_history', $settings['hospital_history'] ?? 'Didirikan dengan komitmen teguh untuk menghadirkan pelayanan kesehatan paripurna, berkeadaban, dan terjangkau bagi seluruh lapisan masyarakat. Berawal dari klinik pratama berkapasitas 20 tempat tidur, NEOS HOSPITAL kini berkembang pesat menjadi pusat rujukan medis komprehensif terakreditasi Paripurna dengan teknologi diagnostik mutakhir.') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Visi Rumah Sakit</label>
                            <textarea name="hospital_vision" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs">{{ old('hospital_vision', $settings['hospital_vision'] ?? 'Menjadi rumah sakit pilihan utama masyarakat yang unggul dalam pelayanan medis, keselamatan pasien, dan inovasi teknologi kesehatan berkelanjutan.') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Misi Rumah Sakit</label>
                            <textarea name="hospital_mission" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs">{{ old('hospital_mission', $settings['hospital_mission'] ?? '1. Memberikan pelayanan medis bermutu tinggi dan berorientasi keselamatan pasien.\n2. Mengembangkan kompetensi tenaga medis profesional secara berkelanjutan.\n3. Mengimplementasikan tata kelola klinis transparan dan ramah pasien.') }}</textarea>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Aturan & Jadwal Jam Besuk Rawat Inap</label>
                        <textarea name="visiting_hours_info" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs">{{ old('visiting_hours_info', $settings['visiting_hours_info'] ?? 'Sesi Pagi: 10:30 - 12:00 WIB | Sesi Sore: 16:30 - 19:30 WIB. Anak-anak di bawah 12 tahun tidak diperkenankan memasuki area perawatan isolasi demi pencegahan infeksi nosokomial.') }}</textarea>
                    </div>

                    <!-- Foto Gedung Khusus Halaman Sejarah RS -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-3" x-data="{ histPreviewTab5: null }">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-slate-900 block">Foto Gedung Utama Halaman Sejarah RS</span>
                                <span class="text-[11px] text-slate-500">Tampil di bagian atas kilas sejarah pendirian rumah sakit</span>
                            </div>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200">Halaman Sejarah</span>
                        </div>
                        <div class="h-44 w-full rounded-xl bg-slate-900 border border-slate-200 overflow-hidden relative shadow-inner">
                            <template x-if="histPreviewTab5">
                                <img :src="histPreviewTab5" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!histPreviewTab5">
                                <img src="{{ \App\Models\Setting::getHistoryImageUrl() }}" alt="Foto Sejarah RS" class="w-full h-full object-cover">
                            </template>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <input type="file" name="history_image" accept="image/*"
                                   @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { histPreviewTab5 = e.target.result; }; reader.readAsDataURL(file); }"
                                   class="block w-full text-[11px] text-slate-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                            @if(!empty($settings['hospital_history_image']))
                                <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer shrink-0">
                                    <input type="checkbox" name="remove_history_image" value="1" class="rounded text-rose-600">
                                    <span>Reset ke Fasad Standar</span>
                                </label>
                            @endif
                        </div>
                    </div>

                    <!-- Foto & Sambutan Direktur Utama di Halaman Sejarah -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-4" x-data="{ dirPreviewTab5: null }">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-slate-900 block">Foto & Sambutan Direktur / Pimpinan RS</span>
                                <span class="text-[11px] text-slate-500">Tampil sebagai kartu sambutan resmi di bawah timeline sejarah RS</span>
                            </div>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-teal-50 text-teal-700 border border-teal-200">Kartu Sambutan</span>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-4">
                            <div class="w-24 h-24 rounded-2xl bg-slate-900 border border-slate-200 overflow-hidden relative shadow-inner shrink-0">
                                <template x-if="dirPreviewTab5">
                                    <img :src="dirPreviewTab5" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!dirPreviewTab5">
                                    <img src="{{ \App\Models\Setting::getDirectorImageUrl() }}" alt="Direktur RS" class="w-full h-full object-cover">
                                </template>
                            </div>
                            <div class="flex-1 w-full space-y-2">
                                <input type="file" name="director_image" accept="image/*"
                                       @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { dirPreviewTab5 = e.target.result; }; reader.readAsDataURL(file); }"
                                       class="block w-full text-[11px] text-slate-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                                @if(!empty($settings['hospital_director_image']))
                                    <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer">
                                        <input type="checkbox" name="remove_director_image" value="1" class="rounded text-rose-600">
                                        <span>Reset Foto Direktur ke Default</span>
                                    </label>
                                @endif
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-slate-200">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Direktur / Pimpinan RS</label>
                                <input type="text" name="hospital_director_name" value="{{ old('hospital_director_name', $settings['hospital_director_name'] ?? 'dr. Budi Setiawan, Sp.B, MARS') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Jabatan Resmi</label>
                                <input type="text" name="hospital_director_title" value="{{ old('hospital_director_title', $settings['hospital_director_title'] ?? 'Direktur Utama NEOS HOSPITAL') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Kutipan Sambutan Pimpinan RS</label>
                                <textarea name="hospital_director_quote" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">{{ old('hospital_director_quote', $settings['hospital_director_quote'] ?? 'Keselamatan pasien dan kesembuhan paripurna adalah amanah kemanusiaan tertinggi yang kami jaga sepenuh hati.') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button Floating Bottom Bar (For Tab 2, 3, 4, 5) -->
        <div x-show="activeTab !== 'hero'" class="sticky bottom-4 z-30 bg-white/95 backdrop-blur-md p-4 rounded-2xl border border-slate-200 shadow-xl flex items-center justify-between">
            <span class="text-xs text-slate-500 font-medium">Perubahan foto dan konfigurasi akan langsung aktif pada seluruh halaman website publik.</span>
            <button type="submit" class="px-8 py-3 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-all shadow-md hover:scale-[1.01]">
                Simpan Seluruh Foto & Pengaturan
            </button>
        </div>
    </form>

    <!-- Hidden Form Delete Facilities -->
    @foreach($facilities as $fac)
        <form id="del-fac-{{ $fac->id }}" method="POST" action="{{ route('admin.facilities.destroy', $fac) }}" class="hidden">
            @csrf
            @method('DELETE')
            <input type="hidden" name="redirect_to" value="web-settings">
        </form>
    @endforeach

    <!-- ========================================================================= -->
    <!-- MODAL 1: TAMBAH SLIDE HERO BARU                                          -->
    <!-- ========================================================================= -->
    <div x-show="showAddSlideModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-slate-100" @click.away="showAddSlideModal = false" x-data="{ newSlidePreview: null }">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Tambah Slide Hero Beranda Baru</h3>
                        <p class="text-xs text-slate-500">Unggah foto dan isi caption untuk slide carousel beranda.</p>
                    </div>
                </div>
                <button type="button" @click="showAddSlideModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.hero-slides.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <!-- Upload Foto Slide -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Foto Background Slide <span class="text-rose-500">*</span></label>
                    <div class="h-44 w-full rounded-2xl bg-slate-900 border border-slate-200 overflow-hidden relative mb-2 shadow-inner flex items-center justify-center">
                        <template x-if="newSlidePreview">
                            <img :src="newSlidePreview" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!newSlidePreview">
                            <div class="text-center text-slate-400 p-4">
                                <svg class="w-8 h-8 mx-auto text-slate-600 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-xs">Pilih file foto resolusi tinggi (JPG, PNG, WEBP maks 25MB)</span>
                            </div>
                        </template>
                    </div>
                    <input type="file" name="image" required accept="image/*"
                           @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { newSlidePreview = e.target.result; }; reader.readAsDataURL(file); }"
                           class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tag / Indikator Tab <span class="text-rose-500">*</span></label>
                        <input type="text" name="tag" placeholder="Contoh: Poli Spesialis Eksekutif" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Badge Sub-Judul</label>
                        <input type="text" name="badge" placeholder="Contoh: Layanan Unggulan Paripurna" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Judul Utama Slide <span class="text-rose-500">*</span></label>
                        <input type="text" name="title" placeholder="Contoh: Pusat Penanganan Bedah Jantung Terintegrasi" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-900">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Lengkap Slide</label>
                        <textarea name="description" rows="2" placeholder="Jelaskan keunggulan dan informasi medis dari slide ini..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Teks Tombol Aksi</label>
                        <input type="text" name="button_text" value="Pendaftaran Pasien Online" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tautan / URL Tombol</label>
                        <input type="text" name="button_url" value="/patient/appointments/create" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampil (Sort Order)</label>
                        <input type="number" name="sort_order" value="{{ count($heroSlides) + 1 }}" min="1" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono">
                    </div>
                    <div class="flex items-center pt-5">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="rounded text-teal-600 focus:ring-teal-500">
                            <span class="text-xs font-bold text-slate-800">Aktifkan Langsung di Beranda</span>
                        </label>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" @click="showAddSlideModal = false" class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-xs">Simpan & Terbitkan Slide</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL 2: EDIT SLIDE HERO                                                 -->
    <!-- ========================================================================= -->
    <div x-show="editSlideModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-slate-100" @click.away="editSlideModal = false" x-data="{ editSlidePreview: null }">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Edit Slide Hero Beranda</h3>
                        <p class="text-xs text-slate-500">Perbarui judul, foto latar, caption, dan tombol aksi.</p>
                    </div>
                </div>
                <button type="button" @click="editSlideModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="'{{ url('admin/hero-slides') }}/' + editingSlide.id" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Ganti Foto Slide -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Foto Slide (Opsional)</label>
                    <div class="h-44 w-full rounded-2xl bg-slate-900 border border-slate-200 overflow-hidden relative mb-2 shadow-inner flex items-center justify-center">
                        <template x-if="editSlidePreview">
                            <img :src="editSlidePreview" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!editSlidePreview">
                            <img :src="editingSlide.image_url" class="w-full h-full object-cover">
                        </template>
                    </div>
                    <input type="file" name="image" accept="image/*"
                           @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { editSlidePreview = e.target.result; }; reader.readAsDataURL(file); }"
                           class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tag / Indikator Tab <span class="text-rose-500">*</span></label>
                        <input type="text" name="tag" x-model="editingSlide.tag" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Badge Sub-Judul</label>
                        <input type="text" name="badge" x-model="editingSlide.badge" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Judul Utama Slide <span class="text-rose-500">*</span></label>
                        <input type="text" name="title" x-model="editingSlide.title" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-900">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Lengkap Slide</label>
                        <textarea name="description" rows="2" x-model="editingSlide.description" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Teks Tombol Aksi</label>
                        <input type="text" name="button_text" x-model="editingSlide.button_text" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tautan / URL Tombol</label>
                        <input type="text" name="button_url" x-model="editingSlide.button_url" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampil (Sort Order)</label>
                        <input type="number" name="sort_order" x-model="editingSlide.sort_order" min="1" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono">
                    </div>
                    <div class="flex items-center pt-5">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" :checked="editingSlide.is_active" class="rounded text-teal-600 focus:ring-teal-500">
                            <span class="text-xs font-bold text-slate-800">Slide Aktif di Beranda</span>
                        </label>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" @click="editSlideModal = false" class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-xs">Simpan Perubahan Slide</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL 3: TAMBAH FASILITAS / FOTO RUANG MEDIS BARU                         -->
    <!-- ========================================================================= -->
    <div x-show="showAddFacilityModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-slate-100" @click.away="showAddFacilityModal = false" x-data="{ newFacPreview: null }">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Tambah Fasilitas Medis Baru</h3>
                        <p class="text-xs text-slate-500">Unggah foto sarana fisik dan ruang perawatan RS.</p>
                    </div>
                </div>
                <button type="button" @click="showAddFacilityModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.facilities.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="redirect_to" value="web-settings">

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Foto Fasilitas <span class="text-rose-500">*</span></label>
                    <div class="h-36 w-full rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden relative mb-2 shadow-inner flex items-center justify-center">
                        <template x-if="newFacPreview">
                            <img :src="newFacPreview" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!newFacPreview">
                            <div class="text-center text-slate-400 p-3">
                                <svg class="w-7 h-7 mx-auto text-slate-400 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-xs">Foto Fasilitas (JPG, PNG maks 25MB)</span>
                            </div>
                        </template>
                    </div>
                    <input type="file" name="photo" required accept="image/*"
                           @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { newFacPreview = e.target.result; }; reader.readAsDataURL(file); }"
                           class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Fasilitas / Ruangan <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" placeholder="Contoh: Unit Perawatan Intensif (ICU/ICCU)" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-900">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi / Lantai Gedung</label>
                        <input type="text" name="location" placeholder="Contoh: Gedung A - Lantai 2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampil</label>
                        <input type="number" name="sort_order" value="{{ count($facilities) + 1 }}" min="0" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Singkat Sarana</label>
                    <textarea name="description" rows="2.5" placeholder="Penjelasan standar sanitasi, alat penunjang, atau daya tampung..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs"></textarea>
                </div>

                <div class="flex items-center">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded text-teal-600 focus:ring-teal-500">
                        <span class="text-xs font-bold text-slate-800">Fasilitas Siap Layanan & Aktif di Website</span>
                    </label>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" @click="showAddFacilityModal = false" class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-xs">Simpan Fasilitas</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL 4: EDIT FASILITAS MEDIS                                             -->
    <!-- ========================================================================= -->
    <div x-show="editFacilityModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-slate-100" @click.away="editFacilityModal = false" x-data="{ editFacPreview: null }">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Edit Fasilitas Medis</h3>
                        <p class="text-xs text-slate-500">Perbarui nama, foto ruangan, lokasi, dan deskripsi.</p>
                    </div>
                </div>
                <button type="button" @click="editFacilityModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="'{{ url('admin/facilities') }}/' + editingFacility.id" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="redirect_to" value="web-settings">

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Foto Fasilitas (Opsional)</label>
                    <div class="h-36 w-full rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden relative mb-2 shadow-inner flex items-center justify-center">
                        <template x-if="editFacPreview">
                            <img :src="editFacPreview" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!editFacPreview">
                            <img :src="editingFacility.photo_url" class="w-full h-full object-cover">
                        </template>
                    </div>
                    <input type="file" name="photo" accept="image/*"
                           @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { editFacPreview = e.target.result; }; reader.readAsDataURL(file); }"
                           class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Fasilitas / Ruangan <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" x-model="editingFacility.name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-900">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi / Lantai Gedung</label>
                        <input type="text" name="location" x-model="editingFacility.location" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampil</label>
                        <input type="number" name="sort_order" x-model="editingFacility.sort_order" min="0" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Singkat Sarana</label>
                    <textarea name="description" rows="2.5" x-model="editingFacility.description" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs"></textarea>
                </div>

                <div class="flex items-center">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" :checked="editingFacility.is_active" class="rounded text-teal-600 focus:ring-teal-500">
                        <span class="text-xs font-bold text-slate-800">Fasilitas Siap Layanan & Aktif</span>
                    </label>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" @click="editFacilityModal = false" class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-xs">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
