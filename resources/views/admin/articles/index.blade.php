@extends('layouts.portal')

@section('title', 'Kelola Artikel & Edukasi Kesehatan')
@section('page-title', 'Artikel & Berita Medis')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Manajemen Artikel Kesehatan</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola artikel edukasi medis, tips kesehatan, dan foto thumbnail utama untuk website.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('articles.index') }}" target="_blank" class="px-3.5 py-2 border border-slate-300 text-slate-700 bg-white hover:bg-slate-50 rounded-xl text-xs font-semibold inline-flex items-center gap-1.5 shadow-2xs">
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Lihat di Web
            </a>
            <a href="{{ route('admin.articles.create') }}" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition-colors shadow-xs inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tulis Artikel Baru
            </a>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('admin.articles.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul artikel atau ringkasan..." class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>

            <div class="w-full sm:w-44">
                <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                    <option value="">Semua Status</option>
                    <option value="PUBLISHED" {{ request('status') === 'PUBLISHED' ? 'selected' : '' }}>PUBLISHED</option>
                    <option value="DRAFT" {{ request('status') === 'DRAFT' ? 'selected' : '' }}>DRAFT</option>
                    <option value="ARCHIVED" {{ request('status') === 'ARCHIVED' ? 'selected' : '' }}>ARCHIVED</option>
                </select>
            </div>

            <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs rounded-xl transition-colors shrink-0">
                Filter
            </button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.articles.index') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-100 text-slate-600 font-semibold text-xs rounded-xl shrink-0">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Article Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($articles->isEmpty())
            <div class="p-12 text-center">
                <p class="text-xs text-slate-500">Belum ada artikel yang dibuat.</p>
                <a href="{{ route('admin.articles.create') }}" class="inline-block mt-3 px-4 py-2 bg-teal-600 text-white text-xs font-semibold rounded-xl">
                    Tulis Artikel Pertama
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-4">Foto & Judul Artikel</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Penulis</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-center">Tanggal Terbit</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($articles as $art)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-14 h-11 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
                                            <img src="{{ $art->featured_image_url }}" alt="{{ $art->title }}" class="w-full h-full object-cover">
                                        </div>
                                        <div class="min-w-0 max-w-sm">
                                            <a href="{{ route('articles.show', $art->slug) }}" target="_blank" class="font-bold text-slate-900 hover:text-teal-700 truncate block transition-colors">
                                                {{ $art->title }}
                                            </a>
                                            <div class="text-[11px] text-slate-400 line-clamp-1 mt-0.5">{{ $art->excerpt }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-lg bg-teal-50 text-teal-800 font-semibold text-[11px]">
                                        {{ $art->category->name ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-medium text-slate-700">
                                    {{ $art->author->name ?? 'Redaksi Medis' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $sBadge = match($art->status) {
                                            'PUBLISHED' => 'bg-emerald-50 text-emerald-700',
                                            'DRAFT' => 'bg-amber-50 text-amber-700',
                                            default => 'bg-slate-100 text-slate-600',
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $sBadge }}">
                                        {{ $art->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center font-mono text-slate-500 text-[11px]">
                                    {{ $art->published_at ? $art->published_at->format('d/m/Y H:i') : '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.articles.edit', $art) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.articles.destroy', $art) }}" onsubmit="return confirm('Hapus artikel {{ $art->title }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-semibold transition-colors">
                                                Hapus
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
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
