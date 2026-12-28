<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CekSehat Triage — Triase Preventif, Panduan Mandiri & Edukasi Obat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body
    class="min-h-screen text-slate-900 antialiased"
    style="background: radial-gradient(circle at 85% 0%, #eef4f9 0%, #dce8f2 52%, #cfdce8 100%);"
    x-data="landingApp()"
>
    {{-- Navbar --}}
    <header class="sticky top-0 z-30 border-b border-[#b9cddc]/80 bg-[#f6f9fc]/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#5f8fae] text-white shadow-sm">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 21s-6.5-4.35-9-8.5C1.2 9.4 3.1 5.5 7 5.5c2.1 0 3.7 1.1 5 2.7 1.3-1.6 2.9-2.7 5-2.7 3.9 0 5.8 3.9 4 7-2.5 4.15-9 8.5-9 8.5Z" opacity="0.22" fill="currentColor" stroke="none"/>
                        <path d="M3.5 12.5h4l2-4.5 3 8.5 2-4h5"/>
                    </svg>
                </span>
                <div>
                    <div class="text-sm font-extrabold tracking-tight text-slate-900 sm:text-base">CekSehat</div>
                    <div class="hidden text-[10px] font-semibold uppercase tracking-wider text-[#4a7896] sm:block">Triase & Edukasi Kesehatan</div>
                </div>
            </a>

            <nav class="hidden items-center gap-6 text-xs font-semibold text-slate-600 md:flex">
                <a href="#simulator" class="transition hover:text-[#2e5874]">Simulasi Triase</a>
                <a href="#fitur" class="transition hover:text-[#2e5874]">Fitur Utama</a>
                <a href="#alur" class="transition hover:text-[#2e5874]">Alur Kerja</a>
                <a href="#faq" class="transition hover:text-[#2e5874]">FAQ</a>
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('consultation') }}" class="rounded-full bg-[#5f8fae] px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#4a7896]">
                        Buka Workspace
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-full border border-[#b9cddc] bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-[#eef4f9]">
                        Masuk
                    </a>
                    <a href="{{ route('register.form') }}" class="rounded-full bg-[#5f8fae] px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#4a7896]">
                        Mulai Triase
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">
        {{-- Hero + Interactive Workspace Preview --}}
        <section class="grid items-center gap-6 lg:grid-cols-12">
            <div class="rounded-[2rem] border border-[#c7d8e5] bg-white/95 p-6 shadow-xl shadow-slate-900/5 backdrop-blur sm:p-9 lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-[#b9cddc] bg-[#eef4f9] px-3.5 py-1 text-[11px] font-bold text-[#3b6988]">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Triase Preventif • Non-Diagnosis
                </div>

                <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-4xl lg:text-[2.65rem]">
                    Cek gejala lebih terarah, pahami panduan rumah & aturan obat.
                </h1>

                <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Ruang konsultasi awal dengan <strong>Agent AI</strong> yang membaca log suhu/nyeri, dipadukan dengan <strong>Panduan Mandiri</strong> (18 kondisi), <strong>Panduan Obat</strong> (12 edukasi OTC), dan eskalasi langsung ke konsultan.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('consultation') }}" class="rounded-full bg-[#5f8fae] px-6 py-3 text-sm font-bold text-white shadow-md transition hover:bg-[#4a7896]">
                        Mulai Konsultasi Agent AI
                    </a>
                    <a href="#simulator" class="rounded-full border border-[#b9cddc] bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-[#eef4f9]">
                        Coba Simulasi Cepat
                    </a>
                </div>

                <div class="mt-8 grid grid-cols-2 gap-3 border-t border-slate-100 pt-6 sm:grid-cols-4">
                    <div class="rounded-2xl border border-[#c7d8e5] bg-[#f4f8fb] p-3">
                        <div class="text-lg font-extrabold text-[#2e5874]">18</div>
                        <div class="text-[11px] font-medium text-slate-600">Kondisi Mandiri</div>
                    </div>
                    <div class="rounded-2xl border border-[#c7d8e5] bg-[#f4f8fb] p-3">
                        <div class="text-lg font-extrabold text-[#2e5874]">12</div>
                        <div class="text-[11px] font-medium text-slate-600">Edukasi Obat</div>
                    </div>
                    <div class="rounded-2xl border border-[#c7d8e5] bg-[#f4f8fb] p-3">
                        <div class="text-lg font-extrabold text-[#2e5874]">3 Level</div>
                        <div class="text-[11px] font-medium text-slate-600">Triase Urgensi</div>
                    </div>
                    <div class="rounded-2xl border border-[#c7d8e5] bg-[#f4f8fb] p-3">
                        <div class="text-lg font-extrabold text-[#2e5874]">PDF</div>
                        <div class="text-[11px] font-medium text-slate-600">Cetak Ringkasan</div>
                    </div>
                </div>
            </div>

            {{-- Interactive Preview Card --}}
            <div class="rounded-[2rem] border border-[#9db7cb] bg-gradient-to-br from-[#6d9ab8] via-[#5a86a3] to-[#436982] p-6 text-white shadow-xl shadow-slate-900/10 sm:p-7 lg:col-span-5">
                <div class="flex items-center justify-between border-b border-white/20 pb-4">
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-100/80">Preview Interaktif</div>
                        <div class="mt-0.5 text-base font-extrabold" x-text="previewData[previewTab].title"></div>
                    </div>
                    <span class="rounded-full border border-white/25 bg-white/15 px-3 py-1 text-[11px] font-semibold" x-text="previewData[previewTab].tag"></span>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-1.5 rounded-2xl bg-slate-950/15 p-1.5 text-[11px] font-semibold">
                    <button type="button" @click="previewTab = 'agent'" class="rounded-xl px-2.5 py-2 transition" :class="previewTab === 'agent' ? 'bg-white text-[#2e5874] shadow-sm' : 'text-white/85 hover:bg-white/10'">Agent AI</button>
                    <button type="button" @click="previewTab = 'catalog'" class="rounded-xl px-2.5 py-2 transition" :class="previewTab === 'catalog' ? 'bg-white text-[#2e5874] shadow-sm' : 'text-white/85 hover:bg-white/10'">Panduan Mandiri</button>
                    <button type="button" @click="previewTab = 'meds'" class="rounded-xl px-2.5 py-2 transition" :class="previewTab === 'meds' ? 'bg-white text-[#2e5874] shadow-sm' : 'text-white/85 hover:bg-white/10'">Panduan Obat</button>
                    <button type="button" @click="previewTab = 'account'" class="rounded-xl px-2.5 py-2 transition" :class="previewTab === 'account' ? 'bg-white text-[#2e5874] shadow-sm' : 'text-white/85 hover:bg-white/10'">Profil & Atur</button>
                </div>

                <div class="mt-4 space-y-2.5 rounded-2xl border border-white/20 bg-white/10 p-4 text-xs backdrop-blur-sm">
                    <p class="leading-relaxed text-slate-50" x-text="previewData[previewTab].desc"></p>
                    <ul class="space-y-1.5 text-[11px] text-slate-100/95">
                        <template x-for="point in previewData[previewTab].points" :key="point">
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                                <span x-text="point"></span>
                            </li>
                        </template>
                    </ul>
                </div>

                <a href="{{ route('consultation') }}" class="mt-5 flex w-full items-center justify-center rounded-full bg-white px-4 py-2.5 text-xs font-extrabold text-[#2e5874] shadow-sm transition hover:bg-slate-100">
                    Buka Fitur Ini di Workspace →
                </a>
            </div>
        </section>

        {{-- Interactive Quick Triage Simulator --}}
        <section id="simulator" class="mt-10 rounded-[2rem] border border-[#c7d8e5] bg-white/95 p-6 shadow-lg shadow-slate-900/5 sm:p-8">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-[#4a7896]">Simulasi Cepat</div>
                    <h2 class="mt-1 text-xl font-extrabold text-slate-900">Cek Estimasi Urgensi Sebelum Masuk Chat</h2>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-[11px] text-slate-500">Simulasi lokal di browser (bukan diagnosis medis)</span>
                    <button type="button" @click="resetSimulator()" class="rounded-full border border-[#c7d8e5] px-3 py-1 text-[11px] font-semibold text-slate-600 transition hover:bg-[#eef4f9]">
                        Reset
                    </button>
                </div>
            </div>

            <div class="mt-5 grid gap-5 lg:grid-cols-12">
                <div class="space-y-4 lg:col-span-7">
                    <div>
                        <label class="block text-xs font-bold text-slate-700">Preset Keluhan</label>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <template x-for="preset in presets" :key="preset.label">
                                <button
                                    type="button"
                                    @click="applyPreset(preset)"
                                    class="rounded-full border px-3.5 py-1.5 text-xs font-semibold transition"
                                    :class="symptomText === preset.text ? 'border-[#5f8fae] bg-[#eef4f9] text-[#2e5874]' : 'border-[#c7d8e5] bg-white text-slate-700 hover:bg-[#f4f8fb]'"
                                    x-text="preset.label"
                                ></button>
                            </template>
                        </div>
                    </div>

                    <div>
                        <label for="sim-symptom" class="block text-xs font-bold text-slate-700">Deskripsi Keluhan</label>
                        <textarea
                            id="sim-symptom"
                            rows="2"
                            x-model="symptomText"
                            placeholder="Contoh: pusing berdenyut, mual setelah makan, demam sejak malam..."
                            class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-white px-4 py-2.5 text-sm focus:border-[#5f8fae] focus:outline-none"
                        ></textarea>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="sim-temp" class="block text-xs font-bold text-slate-700">Suhu Tubuh (°C)</label>
                            <input
                                id="sim-temp"
                                type="number"
                                step="0.1"
                                min="34"
                                max="42"
                                x-model.number="temp"
                                class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-white px-4 py-2.5 text-sm focus:border-[#5f8fae] focus:outline-none"
                            >
                        </div>
                        <div>
                            <div class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <label for="sim-pain">Skala Nyeri</label>
                                <span class="rounded-full bg-[#eef4f9] px-2 py-0.5 text-[11px] text-[#2e5874]" x-text="painScale + '/10'"></span>
                            </div>
                            <input
                                id="sim-pain"
                                type="range"
                                min="0"
                                max="10"
                                x-model.number="painScale"
                                class="mt-3 w-full accent-[#5f8fae]"
                            >
                        </div>
                    </div>

                    <label class="flex cursor-pointer items-center gap-2.5 rounded-2xl border border-red-200 bg-red-50/70 px-4 py-2.5 text-xs font-semibold text-red-800">
                        <input type="checkbox" x-model="redFlag" class="h-4 w-4 rounded border-red-300 text-red-600">
                        <span>Ada nyeri dada, sesak napas berat, pingsan, atau perdarahan</span>
                    </label>
                </div>

                <div class="flex flex-col justify-between rounded-2xl border p-5 lg:col-span-5" :class="resultBoxClass()">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-extrabold uppercase tracking-wider">Estimasi Level</span>
                            <span class="rounded-full bg-white/90 px-2.5 py-0.5 text-xs font-extrabold" x-text="urgencyLevel()"></span>
                        </div>
                        <p class="text-xs font-medium leading-relaxed" x-text="urgencyAdvice()"></p>
                        <div class="rounded-xl bg-white/75 p-3 text-[11px] leading-relaxed text-slate-700">
                            <div class="font-bold text-slate-900">Fokus 0–24 Jam:</div>
                            <div class="mt-0.5" x-text="quickAction()"></div>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-col gap-2 sm:flex-row">
                        <button
                            type="button"
                            @click="copySummary()"
                            class="rounded-full border border-current/25 bg-white/85 px-4 py-2.5 text-xs font-bold transition hover:bg-white"
                            x-text="copied ? 'Tersalin!' : 'Salin Ringkasan'"
                        ></button>
                        <button
                            type="button"
                            @click="goToConsultation()"
                            class="flex-1 rounded-full bg-slate-900 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#5f8fae]"
                        >
                            Bawa ke Konsultasi →
                        </button>
                    </div>
                </div>
            </div>
        </section>

        {{-- Fitur Utama --}}
        <section id="fitur" class="mt-10">
            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-[1.75rem] border border-[#c7d8e5] bg-white/95 p-6 shadow-sm">
                    <div class="inline-flex rounded-full bg-[#eef4f9] px-3 py-1 text-[11px] font-bold text-[#3b6988]">01 • Agent AI</div>
                    <h3 class="mt-4 text-base font-extrabold text-slate-900">Konsultasi & Log Vital</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600">Evaluasi urgensi otomatis, konteks riwayat chat + log suhu/nyeri, eskalasi konsultan, serta cetak/PDF.</p>
                </div>
                <div class="rounded-[1.75rem] border border-[#c7d8e5] bg-white/95 p-6 shadow-sm">
                    <div class="inline-flex rounded-full bg-[#eef4f9] px-3 py-1 text-[11px] font-bold text-[#3b6988]">02 • Mandiri</div>
                    <h3 class="mt-4 text-base font-extrabold text-slate-900">Panduan Mandiri & Kit</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600">18 kondisi dalam grid rapi lengkap dengan langkah 0–15 menit, dukungan rumah non-obat, dan checklist kit darurat.</p>
                </div>
                <div class="rounded-[1.75rem] border border-[#c7d8e5] bg-white/95 p-6 shadow-sm">
                    <div class="inline-flex rounded-full bg-[#eef4f9] px-3 py-1 text-[11px] font-bold text-[#3b6988]">03 • Farmasi Edukasi</div>
                    <h3 class="mt-4 text-base font-extrabold text-slate-900">Panduan Obat Khusus</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600">12 golongan obat/sediaan edukasi dengan fokus aturan pakai aman, interaksi, dan peringatan overdosis tersembunyi.</p>
                </div>
            </div>
        </section>

        {{-- Alur Kerja --}}
        <section id="alur" class="mt-10 rounded-[2rem] border border-[#c7d8e5] bg-white/95 p-6 shadow-sm sm:p-8">
            <div class="text-xs font-bold uppercase tracking-wider text-[#4a7896]">Alur Kerja</div>
            <h2 class="mt-1 text-xl font-extrabold text-slate-900">Dari Keluhan Awal ke Eskalasi Terukur</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-[#c7d8e5] bg-[#f4f8fb] p-4"><div class="text-xs font-extrabold text-[#5f8fae]">Langkah 1</div><div class="mt-1 text-sm font-bold">Input Keluhan</div><p class="mt-1 text-xs text-slate-600">Tulis gejala atau pilih dari katalog.</p></div>
                <div class="rounded-2xl border border-[#c7d8e5] bg-[#f4f8fb] p-4"><div class="text-xs font-extrabold text-[#5f8fae]">Langkah 2</div><div class="mt-1 text-sm font-bold">Pantau Vital</div><p class="mt-1 text-xs text-slate-600">Catat suhu °C & skala nyeri 0–10.</p></div>
                <div class="rounded-2xl border border-[#c7d8e5] bg-[#f4f8fb] p-4"><div class="text-xs font-extrabold text-[#5f8fae]">Langkah 3</div><div class="mt-1 text-sm font-bold">Cek Obat</div><p class="mt-1 text-xs text-slate-600">Verifikasi aturan pakai & interaksi.</p></div>
                <div class="rounded-2xl border border-[#c7d8e5] bg-[#f4f8fb] p-4"><div class="text-xs font-extrabold text-[#5f8fae]">Langkah 4</div><div class="mt-1 text-sm font-bold">Eskalasi / PDF</div><p class="mt-1 text-xs text-slate-600">Teruskan ke konsultan atau cetak.</p></div>
            </div>
        </section>

        {{-- FAQ Accordion --}}
        <section id="faq" class="mt-10 rounded-[2rem] border border-[#c7d8e5] bg-white/95 p-6 shadow-sm sm:p-8">
            <div class="text-xs font-bold uppercase tracking-wider text-[#4a7896]">FAQ</div>
            <h2 class="mt-1 text-xl font-extrabold text-slate-900">Pertanyaan Umum</h2>
            <div class="mt-5 space-y-2.5">
                <template x-for="(item, idx) in faqs" :key="item.q">
                    <div class="rounded-2xl border border-[#c7d8e5] bg-[#f4f8fb]">
                        <button type="button" @click="openFaq = openFaq === idx ? null : idx" class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-bold text-slate-900 sm:text-sm">
                            <span x-text="item.q"></span>
                            <span class="ml-3 text-[#4a7896]" x-text="openFaq === idx ? '−' : '+'"></span>
                        </button>
                        <div x-show="openFaq === idx" x-collapse class="px-4 pb-4 text-xs leading-relaxed text-slate-600" x-text="item.a"></div>
                    </div>
                </template>
            </div>
        </section>
    </main>

    <footer class="mt-12 border-t border-[#b9cddc]/80 bg-[#f6f9fc]/80 py-6 text-center text-xs text-slate-500">
        CekSehat Triage — Edukasi awal & triase preventif, bukan pengganti diagnosis dokter.
    </footer>

    <script>
        function landingApp() {
            return {
                previewTab: 'agent',
                openFaq: 0,
                copied: false,
                symptomText: 'Demam ringan dan badan lemas sejak pagi',
                temp: 37.8,
                painScale: 3,
                redFlag: false,
                presets: [
                    { label: 'Demam Ringan', text: 'Demam ringan dan badan lemas sejak pagi', temp: 37.8, pain: 3, redFlag: false },
                    { label: 'Diare Awal', text: 'Diare cair 3 kali sejak pagi, sedikit mual', temp: 37.5, pain: 4, redFlag: false },
                    { label: 'Nyeri Dada / Sesak', text: 'Sesak napas dan nyeri dada mendadak', temp: 38.4, pain: 8, redFlag: true },
                ],
                previewData: {
                    agent: { title: 'Konsultasi Agent AI', tag: 'LIVE TRIAGE', desc: 'Menganalisis gejala dengan konteks log suhu/nyeri dan riwayat sesi.', points: ['Eskalasi antrean konsultan', 'Salin & Cetak / PDF', 'Fallback terstruktur'] },
                    catalog: { title: 'Panduan Mandiri', tag: '18 KONDISI', desc: 'Langkah 0–15 menit, kompres & dukungan rumah non-obat.', points: ['Grid 4 kolom terstruktur', 'Filter LOW / MED / HIGH', 'Checklist kit darurat'] },
                    meds: { title: 'Panduan Obat', tag: '12 EDUKASI', desc: 'Fokus golongan OTC, aturan pakai aman & peringatan interaksi.', points: ['Cek overdosis tersembunyi', 'Jeda antar obat', 'Kapan ke apoteker'] },
                    account: { title: 'Profil & Pengaturan', tag: 'SESI AMAN', desc: 'Atur mode default, banner red flag, timestamp & password.', points: ['Isolasi peran pasien', 'Rate limiting login/daftar', 'Preferensi tersimpan'] },
                },
                faqs: [
                    { q: 'Apakah CekSehat menggantikan diagnosis dokter?', a: 'Tidak. CekSehat fokus pada triase awal, edukasi perawatan rumah, dan eskalasi ke konsultan/IGD bila ada tanda bahaya.' },
                    { q: 'Apa bedanya Panduan Mandiri dan Panduan Obat?', a: 'Panduan Mandiri membahas penanganan non-obat (kompres, hidrasi, posisi), sedangkan Panduan Obat khusus aturan pakai, interaksi, dan peringatan obat.' },
                    { q: 'Bagaimana cara mencetak hasil konsultasi?', a: 'Di tab Chat & Triase, klik tombol Cetak / PDF untuk menyimpan ringkasan beserta log pemantauan.' },
                ],
                applyPreset(preset) {
                    this.symptomText = preset.text;
                    this.temp = preset.temp;
                    this.painScale = preset.pain;
                    this.redFlag = preset.redFlag;
                },
                resetSimulator() {
                    this.applyPreset(this.presets[0]);
                    this.copied = false;
                },
                urgencyLevel() {
                    const text = (this.symptomText || '').toLowerCase();
                    if (this.redFlag || this.temp >= 39.5 || this.painScale >= 8) return 'HIGH';
                    if (this.temp >= 38.2 || this.painScale >= 5 || text.includes('diare') || text.includes('muntah')) return 'MEDIUM';
                    return 'LOW';
                },
                resultBoxClass() {
                    const lvl = this.urgencyLevel();
                    if (lvl === 'HIGH') return 'border-red-200 bg-red-50 text-red-900';
                    if (lvl === 'MEDIUM') return 'border-amber-200 bg-amber-50 text-amber-900';
                    return 'border-emerald-200 bg-emerald-50 text-emerald-900';
                },
                urgencyAdvice() {
                    const lvl = this.urgencyLevel();
                    if (lvl === 'HIGH') return 'Segera ke IGD / hubungi 119. Jangan menunggu balasan pesan.';
                    if (lvl === 'MEDIUM') return 'Pantau cairan & suhu berkala; pertimbangkan eskalasi ke konsultan.';
                    return 'Dapat mulai dengan hidrasi, istirahat, dan catat log suhu di workspace.';
                },
                quickAction() {
                    const text = (this.symptomText || '').toLowerCase();
                    if (this.urgencyLevel() === 'HIGH') return 'Hentikan aktivitas, duduk tegak, dan siapkan riwayat obat untuk IGD.';
                    if (text.includes('diare')) return 'Siapkan oralit/cairan elektrolit dan pilih makanan lunak rendah minyak.';
                    if (this.temp >= 37.8) return 'Kompres hangat, minum bertahap, dan ukur ulang suhu tiap 4 jam.';
                    return 'Catat durasi keluhan serta pemicu sebelum mulai sesi di /konsultasi.';
                },
                summaryPayload() {
                    const cleanText = (this.symptomText || '').trim() || 'Keluhan awal';
                    return `${cleanText} (Suhu ${this.temp || '-'}°C, Nyeri ${this.painScale}/10, Estimasi ${this.urgencyLevel()})`;
                },
                async copySummary() {
                    const text = this.summaryPayload();
                    try {
                        await navigator.clipboard.writeText(text);
                        this.copied = true;
                        setTimeout(() => (this.copied = false), 1800);
                    } catch (_) {
                        this.copied = false;
                    }
                },
                goToConsultation() {
                    const payload = this.summaryPayload();
                    sessionStorage.setItem('ceksehat_prefill_symptom', payload);
                    localStorage.setItem('ceksehat_prefill_symptom', payload);
                    window.location.href = "{{ route('consultation') }}";
                },
            };
        }
    </script>
</body>
</html>
