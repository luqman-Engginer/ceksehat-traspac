<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CekSehat Triage — Edukasi Gejala Awal & Deteksi Tanda Bahaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .bg-grid {
            background-image:
                linear-gradient(to right, rgba(37, 99, 235, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(37, 99, 235, 0.05) 1px, transparent 1px);
            background-size: 36px 36px;
        }
    </style>
</head>
<body class="min-h-screen bg-white text-slate-900 antialiased">

    {{-- Navbar --}}
    <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/85 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5 group">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-sm font-extrabold text-white shadow-sm shadow-blue-600/30 transition group-hover:scale-105">
                    CS
                </span>
                <div>
                    <span class="block text-sm font-bold tracking-tight text-slate-900">CekSehat</span>
                    <span class="block text-[10px] font-medium uppercase tracking-wider text-blue-600">Triage System</span>
                </div>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-medium text-slate-600 md:flex">
                <a href="#cara-kerja" class="transition hover:text-blue-600">Cara Kerja</a>
                <a href="#fitur" class="transition hover:text-blue-600">Fitur</a>
                <a href="#tingkat-urgensi" class="transition hover:text-blue-600">Skala Triase</a>
            </nav>

            <a
                href="{{ route('consultation') }}"
                class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-blue-600/20 transition hover:bg-blue-700 hover:shadow-md"
            >
                Mulai Konsultasi
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </div>
    </header>

    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-grid">
        <div class="pointer-events-none absolute -top-24 right-0 h-80 w-80 rounded-full bg-blue-100/70 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-0 left-0 h-64 w-64 rounded-full bg-sky-100/60 blur-3xl"></div>

        <div class="relative mx-auto max-w-6xl px-4 pb-16 pt-12 sm:px-6 md:pb-24 md:pt-18">
            <div class="grid items-center gap-12 lg:grid-cols-12">
                {{-- Left Copy --}}
                <div class="lg:col-span-6">
                    <span class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-3.5 py-1 text-xs font-semibold text-blue-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                        Preventif • Deteksi Red Flags • Eskalasi Cepat
                    </span>

                    <h1 class="mt-5 text-4xl font-extrabold leading-[1.12] tracking-tight text-slate-900 sm:text-5xl">
                        Kenali gejala awal dengan <span class="text-blue-600">tenang & terarah</span>.
                    </h1>

                    <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-600">
                        CekSehat membantu masyarakat memahami keluhan ringan, menerapkan langkah pencegahan di rumah,
                        dan mendeteksi tanda bahaya secara otomatis untuk segera diteruskan ke konsultan.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a
                            href="{{ route('consultation') }}"
                            class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-6 py-3.5 text-sm font-semibold text-white shadow-sm shadow-blue-600/25 transition hover:-translate-y-0.5 hover:bg-blue-700 hover:shadow-md"
                        >
                            Cek Gejala Sekarang
                        </a>
                        <a
                            href="#cara-kerja"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50"
                        >
                            Lihat Cara Kerja
                        </a>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs text-slate-500">
                        <span class="flex items-center gap-1.5">
                            <svg class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            Bukan diagnosis medis pasti
                        </span>
                        <span class="flex items-center gap-1.5">
                            <svg class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            Mode demo Pasien & Konsultan
                        </span>
                    </div>
                </div>

                {{-- Right Interactive Triage Preview --}}
                <div class="lg:col-span-6">
                    <div class="rounded-3xl border border-slate-200/90 bg-white p-4 shadow-xl shadow-slate-200/60 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4">
                            <div>
                                <p class="text-xs font-bold text-slate-900">Simulasi Triase Interaktif</p>
                                <p class="text-[11px] text-slate-500">Klik tingkat gejala untuk melihat respons sistem</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-600">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Demo Live
                            </span>
                        </div>

                        {{-- Tabs --}}
                        <div class="mt-4 grid grid-cols-3 gap-2 rounded-xl bg-slate-100 p-1">
                            <button
                                type="button"
                                onclick="setPreview('low')"
                                id="tab-low"
                                class="preview-tab rounded-lg bg-white px-2 py-2 text-xs font-semibold text-emerald-700 shadow-sm transition"
                            >
                                LOW
                            </button>
                            <button
                                type="button"
                                onclick="setPreview('medium')"
                                id="tab-medium"
                                class="preview-tab rounded-lg px-2 py-2 text-xs font-semibold text-slate-600 transition hover:text-slate-900"
                            >
                                MEDIUM
                            </button>
                            <button
                                type="button"
                                onclick="setPreview('high')"
                                id="tab-high"
                                class="preview-tab rounded-lg px-2 py-2 text-xs font-semibold text-slate-600 transition hover:text-slate-900"
                            >
                                HIGH (Red Flag)
                            </button>
                        </div>

                        {{-- Chat Simulation Body --}}
                        <div class="mt-4 space-y-3 rounded-2xl border border-slate-100 bg-slate-50 p-4">
                            <div class="flex items-center justify-between">
                                <span id="sim-badge" class="rounded-full border border-emerald-200 bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800">
                                    LOW — Perawatan Mandiri
                                </span>
                                <span id="sim-status" class="text-[11px] font-semibold text-slate-500">
                                    Status: AI_ASSISTED
                                </span>
                            </div>

                            <div class="ml-auto max-w-[85%] rounded-2xl rounded-tr-sm bg-blue-600 px-4 py-2.5 text-xs leading-relaxed text-white shadow-sm">
                                <p id="sim-user">Demam ringan dan badan agak lemas sejak pagi ini.</p>
                            </div>

                            <div class="mr-auto max-w-[92%] rounded-2xl rounded-tl-sm border border-slate-200 bg-white px-4 py-3 text-xs leading-relaxed text-slate-700 shadow-sm">
                                <span class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-blue-600">
                                    CekSehat AI Preventif
                                </span>
                                <p id="sim-ai">
                                    Istirahat cukup, perbanyak minum air putih, dan pantau suhu tubuh tiap 6 jam. Bila demam lebih dari 3 hari atau muncul sesak napas, segera periksa ke fasilitas kesehatan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Cara Kerja --}}
    <section id="cara-kerja" class="border-y border-slate-200 bg-slate-50 py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-wider text-blue-600">Alur Sederhana</p>
                <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Dari keluhan awal ke arahan tepat</h2>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:shadow-md">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-sm font-extrabold text-blue-600">01</span>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Input Gejala</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Tulis keluhan dengan bahasa sehari-hari atau gunakan tombol gejala cepat di ruang konsultasi.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:shadow-md">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-sm font-extrabold text-blue-600">02</span>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Triase & Edukasi AI</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Sistem mengecek kata kunci tanda bahaya secara deterministik di server sebelum AI menyusun panduan preventif.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:shadow-md">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-sm font-extrabold text-blue-600">03</span>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Eskalasi Konsultan</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Sesi berisiko otomatis ditandai <code>ESCALATED</code> agar konsultan bisa membalas hingga berstatus <code>RESOLVED</code>.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur Utama --}}
    <section id="fitur" class="mx-auto max-w-6xl px-4 py-20 sm:px-6">
        <div class="max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-wider text-blue-600">Keunggulan</p>
            <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Dirancang aman dan mudah digunakan</h2>
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-blue-300">
                <h3 class="text-sm font-bold text-slate-900">TriageService Server-Side</h3>
                <p class="mt-2 text-xs leading-relaxed text-slate-600">
                    Deteksi <em>red flags</em> tidak hanya mengandalkan AI, sehingga hasil urgensi tetap konsisten.
                </p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-blue-300">
                <h3 class="text-sm font-bold text-slate-900">Prompt Preventif Ketat</h3>
                <p class="mt-2 text-xs leading-relaxed text-slate-600">
                    Fokus pada edukasi, hidrasi, dan perawatan rumah—tanpa diagnosis pasti atau resep obat keras.
                </p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-blue-300">
                <h3 class="text-sm font-bold text-slate-900">2 Peran (Pasien & Konsultan)</h3>
                <p class="mt-2 text-xs leading-relaxed text-slate-600">
                    Riwayat pasien terisolasi aman; konsultan punya antrean khusus untuk membalas sesi eskalasi.
                </p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-blue-300">
                <h3 class="text-sm font-bold text-slate-900">Panduan Cepat Terintegrasi</h3>
                <p class="mt-2 text-xs leading-relaxed text-slate-600">
                    Daftar pencegahan dan tanda bahaya selalu tersedia tepat di samping area konsultasi.
                </p>
            </div>
        </div>
    </section>

    {{-- Skala Triase --}}
    <section id="tingkat-urgensi" class="mx-auto max-w-6xl px-4 pb-20 sm:px-6">
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 sm:p-10">
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Skala Triase CekSehat</h2>
            <p class="mt-1.5 text-sm text-slate-600">Setiap keluhan dikelompokkan ke tiga tingkat perhatian agar pengguna tidak panik berlebihan atau menunda kondisi darurat.</p>

            <div class="mt-6 grid gap-4 md:grid-cols-3">
                <div class="rounded-2xl border border-emerald-200 bg-white p-5">
                    <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800">LOW</span>
                    <h3 class="mt-3 text-sm font-bold text-slate-900">Perawatan Mandiri</h3>
                    <p class="mt-1 text-xs text-slate-600">Keluhan ringan dengan fokus istirahat, hidrasi, dan pemantauan mandiri.</p>
                </div>
                <div class="rounded-2xl border border-amber-200 bg-white p-5">
                    <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">MEDIUM</span>
                    <h3 class="mt-3 text-sm font-bold text-slate-900">Pantau Ketat</h3>
                    <p class="mt-1 text-xs text-slate-600">Gejala mulai perlu diwaspadai; sistem menyarankan konsultasi lanjutan.</p>
                </div>
                <div class="rounded-2xl border border-red-200 bg-white p-5">
                    <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-[11px] font-bold text-red-800">HIGH</span>
                    <h3 class="mt-3 text-sm font-bold text-slate-900">Tanda Bahaya / IGD</h3>
                    <p class="mt-1 text-xs text-slate-600">Terdeteksi <em>red flags</em>; segera ke IGD dan sesi otomatis masuk antrean eskalasi.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Footer --}}
    <section class="mx-auto max-w-6xl px-4 pb-16 sm:px-6">
        <div class="relative overflow-hidden rounded-3xl bg-blue-600 p-8 text-white shadow-lg shadow-blue-600/20 sm:p-12 md:flex md:items-center md:justify-between">
            <div class="max-w-xl">
                <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Coba alur triase sekarang</h2>
                <p class="mt-2 text-sm leading-relaxed text-blue-100">
                    Masuk cepat dengan akun <strong>Demo Pasien</strong> atau <strong>Demo Konsultan</strong> untuk melihat seluruh alur dari input gejala sampai balasan konsultan.
                </p>
            </div>
            <a
                href="{{ route('consultation') }}"
                class="mt-6 inline-flex items-center justify-center rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-blue-700 shadow-sm transition hover:bg-blue-50 md:mt-0"
            >
                Buka Ruang Konsultasi
            </a>
        </div>
    </section>

    <footer class="border-t border-slate-200 py-8 text-center text-xs text-slate-500">
        CekSehat Triage — Traspac Competition 2027
    </footer>

    <script>
        const previews = {
            low: {
                badge: 'LOW — Perawatan Mandiri',
                badgeClass: 'rounded-full border border-emerald-200 bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800',
                status: 'Status: AI_ASSISTED',
                user: 'Demam ringan dan badan agak lemas sejak pagi ini.',
                ai: 'Istirahat cukup, perbanyak minum air putih, dan pantau suhu tubuh tiap 6 jam. Bila demam lebih dari 3 hari atau muncul sesak napas, segera periksa ke fasilitas kesehatan.',
                tabClass: 'text-emerald-700'
            },
            medium: {
                badge: 'MEDIUM — Pantau Ketat',
                badgeClass: 'rounded-full border border-amber-200 bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800',
                status: 'Status: ESCALATED',
                user: 'Demam tinggi sudah 3 hari dan pusing berputar saat berdiri.',
                ai: 'Perlu pemantauan ketat dan evaluasi medis. Jaga asupan cairan, catat suhu harian, dan pertimbangkan konsultasi langsung. Sesi ditandai ESCALATED agar konsultan dapat meninjau.',
                tabClass: 'text-amber-700'
            },
            high: {
                badge: 'HIGH — IGD / Eskalasi',
                badgeClass: 'rounded-full border border-red-200 bg-red-100 px-2.5 py-0.5 text-[11px] font-bold text-red-800',
                status: 'Status: ESCALATED',
                user: 'Sesak napas dan nyeri dada mendadak sejak 15 menit lalu.',
                ai: 'Terdeteksi tanda bahaya (red flag). Jangan menunda pemeriksaan—segera menuju IGD atau hubungi layanan darurat terdekat. Sesi Anda otomatis diteruskan ke antrean konsultan.',
                tabClass: 'text-red-700'
            }
        };

        function setPreview(level) {
            const data = previews[level];
            if (!data) return;

            const badge = document.getElementById('sim-badge');
            badge.textContent = data.badge;
            badge.className = data.badgeClass;

            document.getElementById('sim-status').textContent = data.status;
            document.getElementById('sim-user').textContent = data.user;
            document.getElementById('sim-ai').textContent = data.ai;

            ['low', 'medium', 'high'].forEach((k) => {
                const tab = document.getElementById('tab-' + k);
                if (k === level) {
                    tab.className = 'preview-tab rounded-lg bg-white px-2 py-2 text-xs font-semibold shadow-sm transition ' + data.tabClass;
                } else {
                    tab.className = 'preview-tab rounded-lg px-2 py-2 text-xs font-semibold text-slate-600 transition hover:text-slate-900';
                }
            });
        }
    </script>
</body>
</html>
