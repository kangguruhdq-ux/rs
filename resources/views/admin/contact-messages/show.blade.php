@extends('layouts.portal')

@section('title', 'Detail Pesan: ' . $contactMessage->subject)
@section('page-title', 'Detail Pesan Pengunjung')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Pesan Pengunjung</h2>
            <p class="text-xs text-slate-500 mt-0.5">Diterima pada {{ $contactMessage->created_at->format('d F Y, H:i') }} WIB</p>
        </div>
        <a href="{{ route('admin.contact-messages.index') }}" class="px-4 py-2 border border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
            &larr; Kembali ke Kotak Masuk
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 md:p-8 space-y-6">
        {{-- Sender Meta --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-100 gap-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-base">
                    {{ strtoupper(substr($contactMessage->name, 0, 1)) }}
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900 leading-tight">{{ $contactMessage->name }}</h3>
                    <div class="text-xs text-slate-500 flex flex-wrap items-center gap-2 mt-0.5">
                        <a href="mailto:{{ $contactMessage->email }}" class="text-teal-600 hover:underline">{{ $contactMessage->email }}</a>
                        @if($contactMessage->phone)
                            <span>•</span>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contactMessage->phone) }}" target="_blank" class="text-emerald-600 hover:underline font-mono">
                                {{ $contactMessage->phone }} (WhatsApp &rarr;)
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div>
                @php
                    $badge = match($contactMessage->status) {
                        'NEW' => 'bg-amber-100 text-amber-800 border-amber-200',
                        'READ' => 'bg-slate-100 text-slate-700 border-slate-200',
                        'REPLIED' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                    };
                @endphp
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold border {{ $badge }}">
                    Status: {{ $contactMessage->status === 'REPLIED' ? 'Telah Ditindaklanjuti' : ($contactMessage->status === 'NEW' ? 'Baru' : 'Sudah Dibaca') }}
                </span>
            </div>
        </div>

        {{-- Subject & Body --}}
        <div class="space-y-3">
            <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wider text-slate-400">Subjek:</h4>
            <p class="text-base font-bold text-slate-900">{{ $contactMessage->subject }}</p>

            <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wider text-slate-400 pt-2">Isi Pesan:</h4>
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 text-slate-800 text-sm leading-relaxed whitespace-pre-line">
                {{ $contactMessage->message }}
            </div>
        </div>

        {{-- Follow-up / Reply Section --}}
        <div class="pt-6 border-t border-slate-100">
            <h4 class="text-sm font-bold text-slate-900 mb-2">Catatan Tindak Lanjut Administrator</h4>
            <p class="text-xs text-slate-500 mb-4">Catat tindakan yang telah dilakukan (misal: sudah dihubungi via telepon/WhatsApp, pengaduan diteruskan ke tim medis, dll).</p>

            <form method="POST" action="{{ route('admin.contact-messages.reply', $contactMessage) }}" class="space-y-4">
                @csrf
                <textarea name="reply_notes" required rows="4" placeholder="Tuliskan catatan tindak lanjut penanganan pesan ini..." class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden leading-relaxed">{{ old('reply_notes', $contactMessage->reply_notes) }}</textarea>

                @if($contactMessage->replied_at && $contactMessage->repliedBy)
                    <div class="text-[11px] text-slate-400">
                        Terakhir diperbarui oleh <strong class="text-slate-600">{{ $contactMessage->repliedBy->name }}</strong> pada {{ $contactMessage->replied_at->format('d/m/Y H:i') }} WIB
                    </div>
                @endif

                <div class="flex items-center justify-between pt-2">
                    @if($contactMessage->phone)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contactMessage->phone) }}?text={{ urlencode('Halo Bapak/Ibu ' . $contactMessage->name . ', terima kasih telah menghubungi NEOS HOSPITAL terkait: ' . $contactMessage->subject) }}" target="_blank" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-colors inline-flex items-center gap-2">
                            <span>Kirim Pesan WhatsApp</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    @else
                        <div></div>
                    @endif

                    <button type="submit" class="px-6 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold shadow-xs transition-colors">
                        Simpan Tindak Lanjut
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
