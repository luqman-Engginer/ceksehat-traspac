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
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background: radial-gradient(circle at 50% 0%, #eef2ff 0%, #dbeafe 45%, #e2e8f0 100%);
        }
        .glass-frame {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.80), rgba(239, 246, 255, 0.65));
            backdrop-filter: blur(18px);
        }
    </style>
</head>
<body class="min-h-screen text-slate-900 antialiased">
    {{-- Top Navbar --}}
    <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/80 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white shadow-sm shadow-blue-600/20">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 21s-6.5-4.35-9-8.5C1.2 9.4 3.1 5.5 7 5.5c2.1 0 3.7 1.1 5 2.7 1.3-1.6 2.9-2.7 5-2.7 3.9 0 5.8 3.9 4 7-2.5 4.15-9 8.5-9 8.5Z" opacity="0.22" fill="currentColor" stroke="none"/>
                        <path d="M3.5 12.5h4l2-4.5 3 8.5 2-4h5"/>
                    </svg>
                </span>
                <span class="text-sm font-extrabold tracking-tight text-slate-900">CEKSEHAT</span>
            </a>

            <nav class="hidden items-center gap-7 text-xs font-semibold uppercase tracking-wider text-slate-600 md:flex">
                <a href="#preview" class="transition hover:text-blue-600">Preview</a>
                <a href="#layanan" class="transition hover:text-blue-600">Layanan</a>
                <a href="#alur" class="transition hover:text-blue-600">Alur Triase</a>
            </nav>

            <a
                href="{{ route('consultation') }}"
                class="rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-600"
            >
                Mulai Konsultasi
            </a>
        </div>
    </header>

    {{-- Centerpiece Hero --}}
    <section class="mx-auto max-w-6xl px-4 pb-16 pt-12 text-center sm:px-6 md:pt-16">
        <span class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-white/85 px-3.5 py-1 text-[11px] font-semibold text-blue-700">
            Traspac Competition 2027 • Triase Preventif
        </span>

        <h1 class="mx-auto mt-5 max-w-3xl text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">
            Bersih, Terarah, dan Komprehensif untuk Cek Gejala Awal
        </h1>

        <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
            Panduan pencegahan mandiri, deteksi tanda bahaya (<em>red flags</em>) otomatis, katalog dukungan rumah tanpa AI,
            serta eskalasi ke antrean konsultan dalam satu ruang kerja.
        </p>

        <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
            <a
                href="{{ route('consultation') }}"
                class="rounded-full bg-slate-900 px-6 py-3 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-600"
            >
                Buka Ruang Konsultasi
            </a>
            <a
                href="#layanan"
                class="rounded-full border border-slate-300 bg-white/90 px-6 py-3 text-xs font-semibold text-slate-700 transition hover:bg-white"
            >
                Lihat Layanan
            </a>
        </div>

        {{-- Interactive Framed Healthcare Preview --}}
        <div id="preview" class="glass-frame mx-auto mt-12 max-w-5xl rounded-[2rem] border border-white/90 p-4 shadow-xl shadow-blue-950/5 sm:p-7">
            <div class="rounded-[1.5rem] border border-slate-200/80 bg-white/95 p-5 text-left sm:p-7">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-blue-600"></span>
                        <span class="text-xs font-bold tracking-tight text-slate-900">CekSehat Workspace</span>
                    </div>

                    <div class="flex flex-wrap gap-1.5 rounded-full bg-slate-100 p-1 text-[11px] font-semibold">
                        <button type="button" onclick="setHeroMode('low')" id="hero-low" class="rounded-full bg-white px-3 py-1 text-emerald-700 shadow-sm">LOW</button>
                        <button type="button" onclick="setHeroMode('medium')" id="hero-medium" class="rounded-full px-3 py-1 text-slate-600">MEDIUM</button>
                        <button type="button" onclick="setHeroMode('high')" id="hero-high" class="rounded-full px-3 py-1 text-slate-600">HIGH</button>
                    </div>
                </div>

                <div class="relative my-6 overflow-hidden rounded-2xl border border-blue-100 bg-gradient-to-r from-blue-50 via-white to-indigo-50 px-5 py-8 text-center">
                    <div class="pointer-events-none absolute -left-10 -top-10 h-36 w-36 rounded-full bg-blue-400/20 blur-2xl"></div>
                    <div class="pointer-events-none absolute -bottom-12 -right-10 h-40 w-40 rounded-full bg-indigo-400/20 blur-2xl"></div>

                    <p class="relative text-[11px] font-bold uppercase tracking-[0.2em] text-blue-600">Simulasi Triase</p>
                    <div class="relative mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">Healthcare</div>
                    <p id="hero-desc" class="relative mx-auto mt-3 max-w-xl text-xs leading-relaxed text-slate-600 sm:text-sm">
                        Keluhan ringan seperti demam awal mendapat edukasi hidrasi, istirahat, dan jadwal pantau suhu tanpa panik berlebihan.
                    </p>
                </div>

                <div class="grid gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                        <div class="text-[11px] font-semibold text-slate-500">Level Aktif</div>
                        <div id="hero-level" class="mt-1 text-sm font-bold text-emerald-700">LOW — Mandiri</div>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                        <div class="text-[11px] font-semibold text-slate-500">Status Sesi</div>
                        <div id="hero-status" class="mt-1 text-sm font-bold text-slate-900">AI_ASSISTED</div>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl border border-blue-200 bg-blue-600 p-4 text-white">
                        <div>
                            <div class="text-[11px] text-blue-100">Aksi Cepat</div>
                            <div class="text-sm font-bold">Coba di App</div>
                        </div>
                        <a href="{{ route('consultation') }}" class="rounded-xl bg-white px-3 py-1.5 text-xs font-bold text-blue-700 hover:bg-blue-50">
                            Masuk →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Services Grid (4x2) --}}
    <section id="layanan" class="mx-auto max-w-6xl px-4 py-14 sm:px-6">
        <div class="text-center">
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Layanan & Modul Utama</h2>
            <p class="mx-auto mt-2 max-w-xl text-xs text-slate-600 sm:text-sm">
                Dirancang agar tetap berguna saat akses rumah sakit jauh maupun ketika butuh pendampingan lanjutan.
            </p>
        </div>

        @php
            $cards = [
                ['title' => 'Triase Red Flag', 'desc' => 'Deteksi kata kunci darurat di sisi server untuk urgensi LOW, MEDIUM, dan HIGH.'],
                ['title' => 'Edukasi AI Preventif', 'desc' => 'Panduan hidrasi, istirahat, dan pemantauan awal dengan batas aman non-diagnosis.'],
                ['title' => 'Panduan Mandiri', 'desc' => 'Katalog 6 kondisi umum & dukungan rumah aman tanpa bergantung pada AI.'],
                ['title' => 'Kit Darurat Lokal', 'desc' => 'Checklist perlengkapan P3K yang tersimpan otomatis di localStorage browser.'],
                ['title' => 'Antrean Konsultan', 'desc' => 'Filter Semua, Antre, dan Selesai untuk membalas sesi ESCALATED hingga RESOLVED.'],
                ['title' => 'Salin Ringkasan', 'desc' => 'Ekspor cepat catatan keluhan, level triase, dan balasan untuk dibawa ke faskes.'],
                ['title' => 'Auth Terlindungi', 'desc' => 'Password hashing, rate limiting anti brute-force, regenerasi sesi, dan isolasi role.'],
                ['title' => 'Riwayat Terpisah', 'desc' => 'Setiap akun pasien hanya mengakses riwayat miliknya sendiri.'],
            ];
        @endphp

        <div class="mt-9 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($cards as $card)
                <div class="rounded-2xl border border-white/90 bg-white/90 p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200">
                    <div class="flex items-center justify-between">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-blue-50 text-xs font-bold text-blue-600">
                            {{ $loop->iteration }}
                        </span>
                        <span class="text-slate-300">•</span>
                    </div>
                    <h3 class="mt-4 text-sm font-bold text-slate-900">{{ $card['title'] }}</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ $card['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Alur Triase --}}
    <section id="alur" class="mx-auto max-w-6xl px-4 pb-16 sm:px-6">
        <div class="rounded-[2rem] border border-white/90 bg-white/85 p-6 shadow-sm sm:p-10">
            <div class="grid gap-6 md:grid-cols-3">
                <div>
                    <span class="text-xs font-bold text-blue-600">01 / INPUT</span>
                    <h3 class="mt-1 text-base font-bold text-slate-900">Catat Keluhan atau Pilih Katalog</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">Gunakan chat Agent AI atau buka Panduan Mandiri saat sinyal terbatas.</p>
                </div>
                <div>
                    <span class="text-xs font-bold text-blue-600">02 / EVALUASI</span>
                    <h3 class="mt-1 text-base font-bold text-slate-900">Penilaian Urgensi & Red Flags</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">Kondisi berisiko tinggi memunculkan peringatan IGD dan status ESCALATED.</p>
                </div>
                <div>
                    <span class="text-xs font-bold text-blue-600">03 / TINDAK LANJUT</span>
                    <h3 class="mt-1 text-base font-bold text-slate-900">Respons Konsultan & Ringkasan</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">Konsultan menutup sesi menjadi RESOLVED, dan ringkasan siap disalin.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-t border-slate-200/80 bg-white/85 backdrop-blur">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 text-xs text-slate-600 sm:grid-cols-2 lg:grid-cols-4 sm:px-6">
            <div>
                <div class="text-sm font-extrabold text-slate-900">CekSehat Triage</div>
                <p class="mt-2 leading-relaxed text-slate-500">
                    Edukasi awal & triase preventif untuk Traspac Competition 2027. Bukan pengganti diagnosis dokter.
                </p>
            </div>
            <div>
                <div class="font-bold text-slate-900">Navigasi</div>
                <ul class="mt-2.5 space-y-1.5">
                    <li><a href="{{ route('landing') }}" class="hover:text-blue-600">Beranda</a></li>
                    <li><a href="{{ route('consultation') }}" class="hover:text-blue-600">Ruang Konsultasi</a></li>
                    <li><a href="#layanan" class="hover:text-blue-600">Layanan</a></li>
                </ul>
            </div>
            <div>
                <div class="font-bold text-slate-900">Mode Kerja</div>
                <ul class="mt-2.5 space-y-1.5">
                    <li>Agent AI + TriageService</li>
                    <li>Panduan Mandiri (Offline-Ready)</li>
                    <li>Antrean Konsultan</li>
                </ul>
            </div>
            <div>
                <div class="font-bold text-slate-900">Kontak Darurat</div>
                <p class="mt-2.5 text-slate-500">Kondisi gawat darurat: hubungi 119 atau menuju IGD terdekat.</p>
            </div>
        </div>
    </footer>

    <script>
        const heroData = {
            low: {
                desc: 'Keluhan ringan seperti demam awal mendapat edukasi hidrasi, istirahat, dan jadwal pantau suhu tanpa panik berlebihan.',
                level: 'LOW — Mandiri',
                levelClass: 'mt-1 text-sm font-bold text-emerald-700',
                status: 'AI_ASSISTED',
                btnClass: 'rounded-full bg-white px-3 py-1 text-emerald-700 shadow-sm'
            },
            medium: {
                desc: 'Gejala mulai perlu dipantau ketat; sistem menyarankan evaluasi lanjutan dan menyiapkan catatan untuk konsultan.',
                level: 'MEDIUM — Pantau Ketat',
                levelClass: 'mt-1 text-sm font-bold text-amber-700',
                status: 'ESCALATED',
                btnClass: 'rounded-full bg-white px-3 py-1 text-amber-700 shadow-sm'
            },
            high: {
                desc: 'Terdeteksi tanda bahaya (red flag). Prioritas utama adalah menuju IGD terdekat sambil meneruskan sesi ke antrean konsultan.',
                level: 'HIGH — IGD / Eskalasi',
                levelClass: 'mt-1 text-sm font-bold text-red-700',
                status: 'ESCALATED',
                btnClass: 'rounded-full bg-white px-3 py-1 text-red-700 shadow-sm'
            }
        };

        function setHeroMode(mode) {
            const d = heroData[mode];
            if (!d) return;
            document.getElementById('hero-desc').textContent = d.desc;
            const lvl = document.getElementById('hero-level');
            lvl.textContent = d.level;
            lvl.className = d.levelClass;
            document.getElementById('hero-status').textContent = d.status;

            ['low', 'medium', 'high'].forEach((k) => {
                const el = document.getElementById('hero-' + k);
                el.className = k === mode ? d.btnClass : 'rounded-full px-3 py-1 text-slate-600';
            });
        }
    </script>
</body>
</html>
