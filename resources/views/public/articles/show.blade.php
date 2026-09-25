@extends('layouts.public')

@section('title', $article->title . ' - ' . \App\Models\Setting::get('hospital_name', 'SKAGATA HOSPITAL'))

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Main Article Content -->
            <main class="lg:col-span-2">
                <article class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 shadow-xs">
                    <!-- Meta -->
                    <div class="flex items-center gap-3 text-xs mb-4">
                        <span class="px-2.5 py-1 rounded-full font-semibold bg-teal-50 text-teal-700 border border-teal-200/60">
                            {{ $article->category->name ?? 'Kesehatan' }}
                        </span>
                        <span class="text-slate-400">&bull;</span>
                        <time class="text-slate-500 font-medium">
                            {{ $article->published_at ? $article->published_at->isoFormat('D MMMM Y') : $article->created_at->isoFormat('D MMMM Y') }}
                        </time>
                        <span class="text-slate-400">&bull;</span>
                        <span class="text-slate-500">{{ $article->view_count }} pembaca</span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight mb-6">
                        {{ $article->title }}
                    </h1>

                    @if($article->author)
                        <div class="flex items-center gap-3 pb-6 mb-6 border-b border-slate-100">
                            <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-sm">
                                {{ mb_substr($article->author->name, 0, 2) }}
                            </div>
                            <div>
                                <span class="text-xs text-slate-400 block font-medium">Ditinjau oleh Tim Medis:</span>
                                <span class="text-sm font-semibold text-slate-800">{{ $article->author->name }}</span>
                            </div>
                        </div>
                    @endif

                    @if($article->featured_image)
                        <div class="mb-8 rounded-xl overflow-hidden">
                            <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="w-full h-auto object-cover max-h-96">
                        </div>
                    @endif

                    <!-- Body Content -->
                    <div class="prose prose-slate max-w-none text-slate-700 text-base leading-relaxed space-y-4">
                        {!! nl2br(e($article->content)) !!}
                    </div>

                    <div class="mt-10 pt-6 border-t border-slate-100 flex items-center justify-between">
                        <a href="{{ route('public.articles') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-teal-700 hover:text-teal-800">
                            &larr; Kembali ke Indeks Artikel
                        </a>
                        <span class="text-xs text-slate-400">
                            Artikel Kesehatan Edukatif
                        </span>
                    </div>
                </article>
            </main>

            <!-- Sidebar -->
            <aside class="space-y-6">
                <!-- CTA Janji Temu -->
                <div class="bg-slate-900 rounded-2xl p-6 text-white border border-slate-800">
                    <span class="text-xs font-bold uppercase tracking-wider text-teal-400 block mb-2">Konsultasi Medis</span>
                    <h3 class="text-lg font-bold mb-2">Punya Keluhan Kesehatan?</h3>
                    <p class="text-xs text-slate-300 leading-relaxed mb-4">
                        Jangan menunggu hingga gejala memburuk. Jadwalkan konsultasi dengan dokter spesialis kami hari ini.
                    </p>
                    <a href="{{ route('public.doctors') }}" class="w-full block text-center py-2.5 px-4 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold transition-colors">
                        Buat Janji Temu Dokter
                    </a>
                </div>

                <!-- Recent Articles -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-4">Artikel Terkait</h3>
                    <div class="space-y-4">
                        @forelse($recentArticles as $recent)
                            <div class="flex flex-col gap-1 pb-3 border-b border-slate-100 last:border-b-0 last:pb-0">
                                <a href="{{ route('public.articles.show', $recent->slug) }}" class="text-sm font-semibold text-slate-800 hover:text-teal-600 transition-colors line-clamp-2">
                                    {{ $recent->title }}
                                </a>
                                <span class="text-[11px] text-slate-400">
                                    {{ $recent->published_at ? $recent->published_at->format('d M Y') : $recent->created_at->format('d M Y') }}
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 italic">Belum ada artikel lainnya.</p>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection
