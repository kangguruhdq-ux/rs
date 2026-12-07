<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-950 text-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Layar Informasi Antrean Poliklinik - {{ $hospitalName }}</title>

    @if(\App\Models\Setting::getFaviconUrl())
        <link rel="icon" type="image/x-icon" href="{{ \App\Models\Setting::getFaviconUrl() }}">
        <link rel="shortcut icon" href="{{ \App\Models\Setting::getFaviconUrl() }}">
    @else
        <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%230d9488'><path d='M19 10.5h-5.5V5c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v5.5H5c-.83 0-1.5.67-1.5 1.5s.67 1.5 1.5 1.5h5.5V19c0 .83.67 1.5 1.5 1.5s1.5-.67 1.5-1.5v-5.5H19c.83 0 1.5-.67 1.5-1.5s-.67-1.5-1.5-1.5z'/></svg>">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&family=JetBrains+Mono:wght@700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-led { font-family: 'JetBrains Mono', monospace; }
        [x-cloak] { display: none !important; }
        @keyframes pulse-ring {
            0% { transform: scale(0.95); opacity: 0.8; }
            50% { transform: scale(1.05); opacity: 1; }
            100% { transform: scale(0.95); opacity: 0.8; }
        }
        .pulse-call { animation: pulse-ring 2s infinite ease-in-out; }
    </style>
</head>
<body class="h-full flex flex-col justify-between overflow-x-hidden bg-slate-950 text-slate-100 select-none"
      x-data="queueDisplay()"
      x-init="initDisplay()">

    <!-- Top Header Bar -->
    <header class="bg-slate-900 border-b border-slate-800 px-6 py-4 flex items-center justify-between shrink-0 shadow-lg">
        <div class="flex items-center gap-4">
            @if(\App\Models\Setting::getLogoUrl())
                <img src="{{ \App\Models\Setting::getLogoUrl() }}" alt="Logo" class="w-12 h-12 object-contain bg-white rounded-xl p-1">
            @else
                <div class="w-12 h-12 rounded-xl bg-teal-600 text-white flex items-center justify-center font-extrabold text-2xl shadow-md">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                </div>
            @endif
            <div>
                <h1 class="text-xl sm:text-2xl font-black tracking-tight text-white leading-tight">
                    {{ $hospitalName }}
                </h1>
                <p class="text-xs text-teal-400 font-bold uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    Sistem Pemanggilan Antrean Poliklinik Rawat Jalan Terintegrasi
                </p>
            </div>
        </div>

        <div class="flex items-center gap-6">
            <!-- Audio Voice Caller Toggle -->
            <button @click="toggleAudio()" type="button"
                    :class="audioEnabled ? 'bg-emerald-600 text-white border-emerald-500' : 'bg-slate-800 text-amber-300 border-amber-500/50 animate-pulse'"
                    class="px-4 py-2 rounded-xl border text-xs font-bold flex items-center gap-2 transition-all shadow-md">
                <svg x-show="audioEnabled" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                <svg x-show="!audioEnabled" class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/></svg>
                <span x-text="audioEnabled ? 'Panggilan Suara Aktif' : 'Klik Aktifkan Suara'"></span>
            </button>

            <!-- Digital Clock -->
            <div class="text-right">
                <div class="text-2xl sm:text-3xl font-black font-led text-emerald-400 tracking-wider" x-text="currentTime">
                    00:00:00
                </div>
                <div class="text-xs text-slate-400 font-medium" x-text="currentDate">
                    {{ $today->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </div>
    </header>

    <!-- Main Live Screen Area -->
    <main class="flex-1 p-6 flex flex-col gap-6">

        <!-- Active Calling Spotlight Banner -->
        <div x-show="activeAnnouncement" x-cloak
             class="bg-gradient-to-r from-teal-900 via-cyan-900 to-slate-900 border-2 border-teal-400 rounded-3xl p-6 shadow-2xl flex flex-col sm:flex-row items-center justify-between gap-6 pulse-call">
            <div class="flex items-center gap-6">
                <div class="w-20 h-20 rounded-2xl bg-teal-500/20 border-2 border-teal-400 text-teal-300 flex items-center justify-center font-black text-3xl shrink-0">
                    <svg class="w-10 h-10 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                </div>
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-teal-300 bg-teal-950/80 px-3 py-1 rounded-full border border-teal-700/60 inline-block mb-1">
                        PANGGILAN SEKARANG
                    </span>
                    <h2 class="text-4xl sm:text-5xl font-black font-led text-white tracking-wider" x-text="activeAnnouncement ? activeAnnouncement.queue_number : ''"></h2>
                </div>
            </div>

            <div class="text-center sm:text-right">
                <div class="text-sm font-semibold text-teal-200">Silakan Menuju ke:</div>
                <div class="text-2xl sm:text-3xl font-extrabold text-cyan-300" x-text="activeAnnouncement ? activeAnnouncement.clinic_name : ''"></div>
                <div class="text-xs text-slate-400 font-mono mt-0.5" x-text="activeAnnouncement ? activeAnnouncement.location : ''"></div>
            </div>
        </div>

        <!-- Clinic Grid Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 flex-1">
            <template x-for="clinic in clinics" :key="clinic.id">
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 flex flex-col justify-between shadow-lg relative overflow-hidden transition-all hover:border-slate-700">
                    <div>
                        <!-- Header Poliklinik -->
                        <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                            <div>
                                <span class="font-mono text-[10px] font-bold px-2 py-0.5 rounded bg-slate-800 text-teal-400" x-text="clinic.code"></span>
                                <h3 class="text-base font-bold text-white mt-1 leading-snug" x-text="clinic.name"></h3>
                            </div>
                            <span class="text-[10px] text-slate-400 font-mono" x-text="clinic.location"></span>
                        </div>

                        <!-- Ticket Number Display -->
                        <div class="py-6 text-center">
                            <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">
                                Nomor Sedang Dilayani
                            </div>
                            <template x-if="clinic.current_queue">
                                <div>
                                    <div class="text-4xl sm:text-5xl font-black font-led text-emerald-400 tracking-wider" x-text="clinic.current_queue.number"></div>
                                    <div class="text-xs font-semibold text-slate-200 mt-2 truncate" x-text="clinic.current_queue.patient_name"></div>
                                    <div class="text-[11px] text-teal-400 font-medium truncate" x-text="clinic.current_queue.doctor_name"></div>
                                </div>
                            </template>
                            <template x-if="!clinic.current_queue">
                                <div class="text-3xl font-black font-led text-slate-700">
                                    --
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Footer Info Antrean -->
                    <div class="pt-3 border-t border-slate-800 flex items-center justify-between text-xs">
                        <div>
                            <span class="text-slate-500 text-[10px] block">Berikutnya:</span>
                            <span class="font-led font-bold text-slate-300 text-sm" x-text="clinic.next_number"></span>
                        </div>
                        <div class="text-right">
                            <span class="text-slate-500 text-[10px] block">Menunggu:</span>
                            <span class="font-bold text-amber-400 font-mono text-sm" x-text="clinic.waiting_count + ' Pasien'"></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </main>

    <!-- Bottom Marquee Ticker -->
    <footer class="bg-slate-900/90 border-t border-slate-800 px-6 py-3 flex items-center gap-4 text-xs shrink-0">
        <span class="px-2.5 py-1 rounded-md bg-teal-900/80 text-teal-300 font-bold uppercase text-[10px] shrink-0 border border-teal-700">
            INFO PASIEN
        </span>
        <div class="overflow-hidden whitespace-nowrap flex-1">
            <div class="inline-block animate-marquee text-slate-300">
                Harap memperhatikan panggilan nomor antrean Anda melalui layar monitor dan pengeras suara • Siapkan kartu identitas / bukti reservasi saat dipanggil ke meja poliklinik • Layanan IGD dan Laboratorium beroperasi 24 Jam • Dilarang merokok di seluruh lingkungan {{ $hospitalName }} • Terima kasih atas kerjasamanya.
            </div>
        </div>
    </footer>

    <script>
        function queueDisplay() {
            return {
                currentTime: '00:00:00',
                currentDate: '',
                clinics: [],
                activeAnnouncement: null,
                audioEnabled: false,
                lastAnnouncedId: null,

                initDisplay() {
                    this.updateTime();
                    setInterval(() => this.updateTime(), 1000);
                    this.fetchQueues();
                    setInterval(() => this.fetchQueues(), 3000);
                },

                updateTime() {
                    const now = new Date();
                    this.currentTime = now.toTimeString().split(' ')[0];
                },

                toggleAudio() {
                    this.audioEnabled = !this.audioEnabled;
                    if (this.audioEnabled) {
                        this.speakText("Sistem panggilan suara antrean rumah sakit telah diaktifkan.");
                    }
                },

                speakText(text) {
                    if (!window.speechSynthesis) return;
                    window.speechSynthesis.cancel();
                    const utterance = new SpeechSynthesisUtterance(text);
                    utterance.lang = 'id-ID';
                    utterance.rate = 0.9;
                    utterance.pitch = 1.0;

                    // Try to find Indonesian voice
                    const voices = window.speechSynthesis.getVoices();
                    const idVoice = voices.find(v => v.lang.includes('id') || v.lang.includes('ID'));
                    if (idVoice) utterance.voice = idVoice;

                    window.speechSynthesis.speak(utterance);
                },

                async fetchQueues() {
                    try {
                        const res = await fetch('/api/queues/active');
                        if (!res.ok) return;
                        const data = await res.json();
                        this.clinics = data.clinics;
                        if (data.server_date) this.currentDate = data.server_date;

                        if (data.announcement) {
                            this.activeAnnouncement = data.announcement;
                            if (this.audioEnabled && data.announcement.queue_id !== this.lastAnnouncedId) {
                                this.lastAnnouncedId = data.announcement.queue_id;
                                this.speakText(data.announcement.spoken_text);
                            }
                        }
                    } catch (e) {
                        console.error('Queue fetch error:', e);
                    }
                }
            }
        }
    </script>
</body>
</html>
