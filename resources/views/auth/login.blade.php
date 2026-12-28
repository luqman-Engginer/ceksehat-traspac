<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk / Daftar — CekSehat Triage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body
    class="min-h-screen text-slate-900 antialiased"
    style="background: radial-gradient(circle at 85% 0%, #eef4f9 0%, #dce8f2 52%, #cfdce8 100%);"
>
    @php
        $activeTab = ($tab ?? 'login') === 'register' ? 'register' : 'login';
    @endphp

    <div class="mx-auto flex min-h-screen max-w-5xl flex-col justify-center px-4 py-8 sm:px-6">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 rounded-full border border-[#b9cddc] bg-white/90 px-4 py-1.5 text-xs font-bold text-[#2e5874] shadow-sm transition hover:bg-[#eef4f9]">
                ← Kembali ke Landing Page
            </a>
            <div class="inline-flex rounded-full border border-[#b9cddc] bg-white/90 p-1 text-xs font-bold shadow-sm">
                <a
                    href="{{ route('login') }}"
                    class="rounded-full px-4 py-1.5 transition {{ $activeTab === 'login' ? 'bg-[#5f8fae] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                >
                    Masuk
                </a>
                <a
                    href="{{ route('register.form') }}"
                    class="rounded-full px-4 py-1.5 transition {{ $activeTab === 'register' ? 'bg-[#5f8fae] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                >
                    Daftar
                </a>
            </div>
        </div>

        <div class="grid overflow-hidden rounded-[2rem] border border-[#c7d8e5] bg-white/95 shadow-xl shadow-slate-900/10 lg:grid-cols-12">
            {{-- Panel Kiri --}}
            <div class="relative flex flex-col justify-between overflow-hidden bg-gradient-to-br from-[#6d9ab8] via-[#5a86a3] to-[#436982] p-7 text-white sm:p-8 lg:col-span-5">
                <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-white/10 blur-2xl"></div>
                <div class="relative">
                    <div class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/15 px-3 py-1 text-[11px] font-semibold text-slate-50">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-200"></span>
                        CekSehat Triage
                    </div>
                    <h2 class="mt-5 text-2xl font-extrabold tracking-tight">
                        {{ $activeTab === 'login' ? 'Akses Ruang Triase' : 'Mulai Akun Baru' }}
                    </h2>
                    <p class="mt-2.5 text-xs leading-relaxed text-slate-100/90 sm:text-sm">
                        {{ $activeTab === 'login'
                            ? 'Masuk untuk melanjutkan sesi konsultasi, log suhu/nyeri, dan riwayat eskalasi.'
                            : 'Daftar untuk menyimpan riwayat konsultasi preventif dan panduan mandiri secara terstruktur.' }}
                    </p>

                    <div class="mt-6 space-y-2.5 text-xs">
                        <div class="rounded-2xl border border-white/20 bg-white/10 p-3.5 backdrop-blur-sm">
                            <div class="font-bold text-white">Rate Limiting & Normalisasi</div>
                            <p class="mt-0.5 text-[11px] text-slate-100/85">Proteksi brute-force di server tanpa membocorkan status akun.</p>
                        </div>
                        <div class="rounded-2xl border border-white/20 bg-white/10 p-3.5 backdrop-blur-sm">
                            <div class="font-bold text-white">Fallback AI Terstruktur</div>
                            <p class="mt-0.5 text-[11px] text-slate-100/85">Tetap memberi panduan 0–24 jam dan red flags meski koneksi bermasalah.</p>
                        </div>
                    </div>
                </div>

                <p class="relative mt-8 border-t border-white/20 pt-4 text-[11px] text-slate-100/85">
                    Edukasi awal & triase preventif, bukan pengganti diagnosis dokter.
                </p>
            </div>

            {{-- Panel Kanan (Form) --}}
            <div class="p-6 sm:p-9 lg:col-span-7" x-data="{ showPass: false }">
                @if (session('status'))
                    <div class="mb-4 rounded-2xl border border-[#9db7cb] bg-[#eef4f9] px-4 py-3 text-xs font-semibold text-[#2e5874]">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs font-semibold text-amber-900">
                        <div>{{ $errors->first() }}</div>
                        @if ($activeTab === 'login' && session('show_register_cta'))
                            <div class="mt-2">
                                Belum punya akun?
                                <a href="{{ route('register.form') }}" class="underline decoration-amber-700 underline-offset-2 hover:text-amber-950">
                                    Daftar akun baru di sini
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

                @if ($activeTab === 'login')
                    <div class="space-y-5">
                        <div>
                            <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#4a7896]">Autentikasi</div>
                            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">Masuk ke Workspace</h1>
                            <p class="mt-1 text-xs text-slate-600">Masukkan email dan password akun kamu.</p>
                        </div>

                        <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                            @csrf
                            <div>
                                <label for="login-email" class="block text-xs font-bold text-slate-700">Email</label>
                                <input
                                    id="login-email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="email"
                                    placeholder="nama@email.com"
                                    class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-[#f4f8fb] px-4 py-3 text-sm text-slate-900 transition focus:border-[#5f8fae] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#5f8fae]/15"
                                >
                            </div>
                            <div>
                                <div class="flex items-center justify-between">
                                    <label for="login-password" class="block text-xs font-bold text-slate-700">Password</label>
                                    <button type="button" @click="showPass = !showPass" class="text-[11px] font-semibold text-[#4a7896] hover:underline">
                                        <span x-show="!showPass">Tampilkan</span>
                                        <span x-show="showPass">Sembunyikan</span>
                                    </button>
                                </div>
                                <input
                                    id="login-password"
                                    :type="showPass ? 'text' : 'password'"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password"
                                    class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-[#f4f8fb] px-4 py-3 text-sm text-slate-900 transition focus:border-[#5f8fae] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#5f8fae]/15"
                                >
                            </div>
                            <button
                                type="submit"
                                class="w-full rounded-full bg-[#5f8fae] px-6 py-3 text-sm font-bold text-white shadow-md transition hover:bg-[#4a7896]"
                            >
                                Masuk ke Workspace
                            </button>
                        </form>

                        <div class="border-t border-slate-100 pt-4 text-xs text-slate-600">
                            Belum punya akun?
                            <a href="{{ route('register.form') }}" class="font-bold text-[#2e5874] hover:underline">Daftar di sini</a>
                        </div>
                    </div>
                @else
                    <div class="space-y-5">
                        <div>
                            <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#4a7896]">Registrasi</div>
                            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">Daftar Akun Baru</h1>
                            <p class="mt-1 text-xs text-slate-600">Buat akun baru dan langsung masuk ke workspace.</p>
                        </div>

                        <form method="POST" action="{{ route('register') }}" class="space-y-4">
                            @csrf
                            <div>
                                <label for="reg-name" class="block text-xs font-bold text-slate-700">Nama Lengkap</label>
                                <input
                                    id="reg-name"
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    autofocus
                                    autocomplete="name"
                                    placeholder="Nama lengkap"
                                    class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-[#f4f8fb] px-4 py-3 text-sm text-slate-900 transition focus:border-[#5f8fae] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#5f8fae]/15"
                                >
                            </div>
                            <div>
                                <label for="reg-email" class="block text-xs font-bold text-slate-700">Email</label>
                                <input
                                    id="reg-email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="email"
                                    placeholder="nama@email.com"
                                    class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-[#f4f8fb] px-4 py-3 text-sm text-slate-900 transition focus:border-[#5f8fae] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#5f8fae]/15"
                                >
                            </div>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label for="reg-password" class="block text-xs font-bold text-slate-700">Password</label>
                                    <input
                                        id="reg-password"
                                        :type="showPass ? 'text' : 'password'"
                                        name="password"
                                        required
                                        autocomplete="new-password"
                                        placeholder="Min. 8 karakter"
                                        class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-[#f4f8fb] px-4 py-3 text-sm text-slate-900 transition focus:border-[#5f8fae] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#5f8fae]/15"
                                    >
                                </div>
                                <div>
                                    <label for="reg-password-confirm" class="block text-xs font-bold text-slate-700">Ulangi Password</label>
                                    <input
                                        id="reg-password-confirm"
                                        :type="showPass ? 'text' : 'password'"
                                        name="password_confirmation"
                                        required
                                        autocomplete="new-password"
                                        placeholder="Ulangi password"
                                        class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-[#f4f8fb] px-4 py-3 text-sm text-slate-900 transition focus:border-[#5f8fae] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#5f8fae]/15"
                                    >
                                </div>
                            </div>
                            <div class="flex items-center justify-between text-[11px]">
                                <button type="button" @click="showPass = !showPass" class="font-semibold text-[#4a7896] hover:underline">
                                    <span x-show="!showPass">Tampilkan password</span>
                                    <span x-show="showPass">Sembunyikan password</span>
                                </button>
                                <span class="text-slate-500">Peran pasien dikunci di server</span>
                            </div>
                            <button
                                type="submit"
                                class="w-full rounded-full bg-[#5f8fae] px-6 py-3 text-sm font-bold text-white shadow-md transition hover:bg-[#4a7896]"
                            >
                                Daftar & Masuk
                            </button>
                        </form>

                        <div class="border-t border-slate-100 pt-4 text-xs text-slate-600">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="font-bold text-[#2e5874] hover:underline">Masuk di sini</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
