@extends('layouts.public')

@section('title', 'Artikel & Edukasi Kesehatan - ' . \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL'))

@section('content')
<!-- Header -->
<div class="bg-slate-900 text-white py-14 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-400 bg-teal-950/60 border border-teal-500/30 px-3 py-1 rounded-full">
                Edukasi & Informasi Medis
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white mt-4 mb-3">
                Wawasan Kesehatan Tepercaya
            </h1>
            <p class="text-slate-300 text-base leading-relaxed">
                Artikel medis terverifikasi, tips hidup sehat, pencegahan penyakit, dan update penanganan klinis dari para dokter dan praktisi kesehatan kami.
            </p>
        </div>
    </div>
</div>

<!-- Search Bar -->
<div class="bg-white border-b border-slate-200 py-6 sticky top-16 z-20 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('articles.index') }}" class="flex gap-4">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari topik kesehatan, gejala, atau nama penyakit..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-semibold text-sm transition-colors shrink-0">
                Cari Artikel
            </button>
            @if(request('search'))
                <a href="{{ route('articles.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-600 text-sm font-medium transition-colors shrink-0">
                    Reset
                </a>
            @endif
        </form>
    </div>
</div>

<!-- Articles Grid -->
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($articles->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center max-w-lg mx-auto">
                <h3 class="text-base font-bold text-slate-900 mb-1">Belum Ada Artikel</h3>
                <p class="text-sm text-slate-500 mb-6">Tidak ditemukan artikel yang sesuai dengan pencarian Anda.</p>
                <a href="{{ route('articles.index') }}" class="inline-block px-4 py-2 bg-slate-100 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-200">
                    Semua Artikel
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($articles as $idx => $article)
                    @php
                        $artImgMap = [0 => 'article-1.jpg', 1 => 'article-2.jpg', 2 => 'article-3.jpg'];
                        $artImg = $artImgMap[$idx % 3];
                    @endphp
                    <article class="interactive-card bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="w-full h-48 overflow-hidden bg-slate-100 relative group">
                                @if($article->featured_image)
                                    <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <img src="{{ asset('images/' . $artImg) }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @endif
                                <span class="absolute top-3 left-3 text-[10px] font-bold px-2.5 py-1 rounded-full bg-white/90 text-teal-800 backdrop-blur-xs border border-teal-100 shadow-2xs uppercase tracking-wider">
                                    {{ $article->category->name ?? 'Kesehatan Umum' }}
                                </span>
                            </div>

                            <div class="p-6">
                                <div class="flex items-center justify-between mb-3 text-xs">
                                    <time class="text-slate-400 font-medium">
                                        {{ $article->published_at ? $article->published_at->format('d M Y') : $article->created_at->format('d M Y') }}
                                    </time>
                                    <span class="text-slate-400 text-[11px] font-mono">
                                        {{ number_format($article->view_count) }}x dibaca
                                    </span>
                                </div>

                                <h2 class="text-base font-bold text-slate-900 leading-snug mb-2.5 hover:text-teal-700 transition-colors">
                                    <a href="{{ route('articles.show', $article->slug) }}">
                                        {{ $article->title }}
                                    </a>
                                </h2>

                                <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                                    {{ $article->excerpt ?? Str::limit(strip_tags($article->content), 120) }}
                                </p>
                            </div>
                        </div>

                        <div class="p-6 pt-0 border-t border-slate-100 flex items-center justify-between mt-4">
                            <span class="text-[11px] text-teal-700 font-semibold">
                                NEOS Editorial Medis
                            </span>
                            <a href="{{ route('articles.show', $article->slug) }}" class="inline-flex items-center gap-1 text-xs font-bold text-teal-700 hover:text-teal-800 transition-colors">
                                Baca Selengkapnya &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-10">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
