<div
    class="min-h-screen text-slate-900 antialiased"
    style="background: radial-gradient(circle at 50% 0%, #eef2ff 0%, #dbeafe 42%, #e2e8f0 100%);"
>
    {{-- Header --}}
    <header class="sticky top-0 z-20 border-b border-slate-200/70 bg-white/80 backdrop-blur-md">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3.5 sm:px-6">
            <div class="flex items-center gap-3">
                <a
                    href="{{ route('landing') }}"
                    class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-blue-200 hover:text-blue-700"
                >
                    ← Beranda
                </a>
                <div class="flex items-center gap-2.5">
                    <span class="hidden h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white shadow-sm shadow-blue-600/20 sm:flex">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 21s-6.5-4.35-9-8.5C1.2 9.4 3.1 5.5 7 5.5c2.1 0 3.7 1.1 5 2.7 1.3-1.6 2.9-2.7 5-2.7 3.9 0 5.8 3.9 4 7-2.5 4.15-9 8.5-9 8.5Z" opacity="0.22" fill="currentColor" stroke="none"/>
                            <path d="M3.5 12.5h4l2-4.5 3 8.5 2-4h5"/>
                        </svg>
                    </span>
                    <div>
                        <h1 class="text-sm font-extrabold leading-tight tracking-tight text-slate-900 sm:text-base">CekSehat Triage</h1>
                        <p class="hidden text-[11px] text-slate-500 sm:block">Triase preventif, panduan mandiri & eskalasi konsultan</p>
                    </div>
                </div>
            </div>

            @auth
                <div class="flex items-center gap-2">
                    <span class="hidden rounded-full border border-blue-200/80 bg-white/90 px-3 py-1 text-xs font-semibold text-blue-700 md:inline">
                        {{ $isConsultant ? 'Konsultan' : 'Pasien' }} • {{ auth()->user()->name }}
                    </span>
                    <button
                        type="button"
                        wire:click="setWorkspaceMode('account')"
                        class="rounded-full border px-3.5 py-1.5 text-xs font-semibold transition {{ $workspaceMode === 'account' ? 'border-blue-600 bg-blue-600 text-white shadow-sm' : 'border-slate-300 bg-white text-slate-700 hover:border-blue-200 hover:text-blue-700' }}"
                    >
                        Profil & Pengaturan
                    </button>
                    <button
                        type="button"
                        wire:click="logout"
                        class="rounded-full border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Keluar
                    </button>
                </div>
            @endauth
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-7 sm:px-6">
        @guest
            <div class="mx-auto grid max-w-5xl items-stretch gap-6 py-2 lg:grid-cols-12">
                {{-- Panel Brand & Keamanan --}}
                <div class="relative flex flex-col justify-between overflow-hidden rounded-[2rem] border border-blue-200/60 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 p-7 text-white shadow-xl shadow-blue-950/10 sm:p-8 lg:col-span-5">
                    <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-white/10 blur-2xl"></div>
                    <div class="pointer-events-none absolute -bottom-20 -left-16 h-56 w-56 rounded-full bg-sky-300/15 blur-2xl"></div>

                    <div class="relative">
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[11px] font-semibold text-blue-50">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                            Keamanan Aktif
                        </div>

                        <h2 class="mt-5 text-2xl font-extrabold tracking-tight sm:text-3xl">
                            Akses Ruang Triase
                        </h2>
                        <p class="mt-2.5 text-sm leading-relaxed text-blue-100">
                            Masuk untuk melanjutkan catatan gejala atau daftar akun pasien baru dengan perlindungan sesi terisolasi.
                        </p>

                        <div class="mt-7 space-y-3">
                            <div class="rounded-2xl border border-white/15 bg-white/10 p-3.5 backdrop-blur-sm">
                                <div class="text-xs font-bold text-white">Password Hashing & Validasi</div>
                                <p class="mt-0.5 text-[11px] text-blue-100">Minimal 8 karakter dengan konfirmasi & enkripsi server.</p>
                            </div>
                            <div class="rounded-2xl border border-white/15 bg-white/10 p-3.5 backdrop-blur-sm">
                                <div class="text-xs font-bold text-white">Rate Limiting Anti Brute-Force</div>
                                <p class="mt-0.5 text-[11px] text-blue-100">Membatasi percobaan masuk/daftar berlebih per IP & email.</p>
                            </div>
                            <div class="rounded-2xl border border-white/15 bg-white/10 p-3.5 backdrop-blur-sm">
                                <div class="text-xs font-bold text-white">Isolasi Peran & Riwayat</div>
                                <p class="mt-0.5 text-[11px] text-blue-100">Peran pasien dikunci di server; antrean konsultan terpisah.</p>
                            </div>
                        </div>
                    </div>

                    <p class="relative mt-8 border-t border-white/15 pt-4 text-[11px] text-blue-100">
                        Edukasi awal & triase preventif, bukan pengganti diagnosis dokter.
                    </p>
                </div>

                {{-- Kartu Masuk / Daftar --}}
                <div
                    class="rounded-[2rem] border border-white/90 bg-white/90 p-6 shadow-xl shadow-blue-950/5 backdrop-blur-md sm:p-8 lg:col-span-7"
                    x-data="{ showPass: false }"
                >
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-extrabold tracking-tight text-slate-900">
                                {{ $authMode === 'login' ? 'Selamat datang kembali' : 'Buat akun pasien' }}
                            </h3>
                            <p class="text-xs text-slate-500">
                                {{ $authMode === 'login' ? 'Gunakan akun terdaftar untuk membuka riwayat konsultasi.' : 'Gratis untuk cek gejala awal & panduan mandiri.' }}
                            </p>
                        </div>

                        <div class="inline-flex rounded-full bg-slate-100 p-1">
                            <button
                                type="button"
                                wire:click="switchAuthMode('login')"
                                class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $authMode === 'login' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                            >
                                Masuk
                            </button>
                            <button
                                type="button"
                                wire:click="switchAuthMode('register')"
                                class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $authMode === 'register' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                            >
                                Daftar
                            </button>
                        </div>
                    </div>

                    @if ($authError !== '')
                        <div class="mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700">
                            {{ $authError }}
                        </div>
                    @endif

                    @if (app()->environment(['local', 'testing']))
                        <div class="mt-5 flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-blue-100 bg-blue-50/60 px-4 py-3">
                            <div>
                                <div class="text-[11px] font-bold text-blue-900">Akses Demo Cepat</div>
                                <div class="text-[10px] text-blue-700/80">Hanya aktif di lingkungan local/testing</div>
                            </div>
                            <div class="flex gap-2">
                                <button
                                    type="button"
                                    wire:click="loginDemo('pasien@demo.id')"
                                    class="rounded-full bg-blue-600 px-3.5 py-1.5 text-[11px] font-semibold text-white shadow-sm transition hover:bg-blue-700"
                                >
                                    Demo Pasien
                                </button>
                                <button
                                    type="button"
                                    wire:click="loginDemo('konsultan@demo.id')"
                                    class="rounded-full border border-blue-200 bg-white px-3.5 py-1.5 text-[11px] font-semibold text-blue-700 transition hover:bg-blue-50"
                                >
                                    Demo Konsultan
                                </button>
                            </div>
                        </div>
                    @endif

                    @if ($authMode === 'login')
                        <form wire:submit="login" class="mt-5 space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700">Alamat Email</label>
                                <input
                                    type="email"
                                    wire:model="email"
                                    autocomplete="email"
                                    class="mt-1.5 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm transition focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-500/10"
                                    placeholder="nama@email.com"
                                >
                                @error('email') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <div class="flex items-center justify-between">
                                    <label class="block text-xs font-bold text-slate-700">Password</label>
                                    <button type="button" @click="showPass = !showPass" class="text-[11px] font-semibold text-blue-600 hover:underline">
                                        <span x-show="!showPass">Tampilkan</span>
                                        <span x-show="showPass">Sembunyikan</span>
                                    </button>
                                </div>
                                <input
                                    :type="showPass ? 'text' : 'password'"
                                    wire:model="password"
                                    autocomplete="current-password"
                                    class="mt-1.5 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm transition focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-500/10"
                                    placeholder="Masukkan password"
                                >
                                @error('password') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="mt-2 w-full rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-md shadow-blue-600/20 transition hover:from-blue-700 hover:to-indigo-700 disabled:opacity-60"
                            >
                                <span wire:loading.remove wire:target="login">Masuk ke Konsultasi</span>
                                <span wire:loading wire:target="login">Memverifikasi...</span>
                            </button>
                        </form>
                    @else
                        <form wire:submit="register" class="mt-5 space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700">Nama Lengkap</label>
                                <input
                                    type="text"
                                    wire:model="name"
                                    autocomplete="name"
                                    class="mt-1.5 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm transition focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-500/10"
                                    placeholder="Nama sesuai identitas"
                                >
                                @error('name') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700">Alamat Email</label>
                                <input
                                    type="email"
                                    wire:model="email"
                                    autocomplete="email"
                                    class="mt-1.5 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm transition focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-500/10"
                                    placeholder="nama@email.com"
                                >
                                @error('email') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700">Password (min. 8)</label>
                                    <input
                                        :type="showPass ? 'text' : 'password'"
                                        wire:model="password"
                                        autocomplete="new-password"
                                        class="mt-1.5 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm transition focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-500/10"
                                        placeholder="Minimal 8 karakter"
                                    >
                                    @error('password') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700">Konfirmasi Password</label>
                                    <input
                                        :type="showPass ? 'text' : 'password'"
                                        wire:model="password_confirmation"
                                        autocomplete="new-password"
                                        class="mt-1.5 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm transition focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-500/10"
                                        placeholder="Ulangi password"
                                    >
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-[11px]">
                                <button type="button" @click="showPass = !showPass" class="font-semibold text-blue-600 hover:underline">
                                    <span x-show="!showPass">Tampilkan password</span>
                                    <span x-show="showPass">Sembunyikan password</span>
                                </button>
                                <span class="text-slate-500">Akun otomatis terdaftar sebagai Pasien</span>
                            </div>

                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="mt-1 w-full rounded-full bg-slate-900 px-5 py-3 text-sm font-bold text-white shadow-md transition hover:bg-blue-600 disabled:opacity-60"
                            >
                                <span wire:loading.remove wire:target="register">Daftar & Mulai Konsultasi</span>
                                <span wire:loading wire:target="register">Membuat akun...</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @else
            {{-- Mode Utama: Agent AI, Panduan Mandiri (atau sub-tab saat di Profil & Pengaturan) --}}
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                @if ($workspaceMode !== 'account')
                    <div class="inline-flex flex-wrap rounded-full border border-white/80 bg-white/80 p-1 shadow-sm backdrop-blur">
                        <button
                            type="button"
                            wire:click="setWorkspaceMode('agent')"
                            class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $workspaceMode === 'agent' ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            Konsultasi Agent AI
                        </button>
                        <button
                            type="button"
                            wire:click="setWorkspaceMode('catalog')"
                            class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $workspaceMode === 'catalog' ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            Panduan Mandiri
                        </button>
                    </div>
                @else
                    <button
                        type="button"
                        wire:click="setWorkspaceMode('agent')"
                        class="inline-flex items-center gap-1.5 rounded-full border border-white/80 bg-white/85 px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm backdrop-blur transition hover:border-blue-200 hover:text-blue-700"
                    >
                        ← Kembali ke Konsultasi
                    </button>
                @endif

                @if ($workspaceMode === 'agent')
                    <div class="inline-flex rounded-full border border-white/80 bg-white/80 p-1 text-xs font-semibold shadow-sm backdrop-blur">
                        <button
                            type="button"
                            wire:click="setAgentTab('chat')"
                            class="rounded-full px-3.5 py-1.5 transition {{ $agentTab === 'chat' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            Chat & Triase
                        </button>
                        <button
                            type="button"
                            wire:click="setAgentTab('queue')"
                            class="rounded-full px-3.5 py-1.5 transition {{ $agentTab === 'queue' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            {{ $isConsultant ? 'Antrean' : 'Riwayat' }} ({{ $consultations->count() }})
                        </button>
                        <button
                            type="button"
                            wire:click="setAgentTab('guides')"
                            class="rounded-full px-3.5 py-1.5 transition {{ $agentTab === 'guides' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            Panduan Cepat
                        </button>
                    </div>
                @elseif ($workspaceMode === 'catalog')
                    <div class="inline-flex rounded-full border border-white/80 bg-white/80 p-1 text-xs font-semibold shadow-sm backdrop-blur">
                        <button
                            type="button"
                            wire:click="setCatalogTab('conditions')"
                            class="rounded-full px-3.5 py-1.5 transition {{ $catalogTab === 'conditions' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            Katalog Kondisi
                        </button>
                        <button
                            type="button"
                            wire:click="setCatalogTab('kit')"
                            class="rounded-full px-3.5 py-1.5 transition {{ $catalogTab === 'kit' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            Kit Darurat
                        </button>
                    </div>
                @else
                    <div class="inline-flex rounded-full border border-white/80 bg-white/80 p-1 text-xs font-semibold shadow-sm backdrop-blur">
                        <button
                            type="button"
                            wire:click="setAccountTab('profile')"
                            class="rounded-full px-3.5 py-1.5 transition {{ $accountTab === 'profile' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            Profil User
                        </button>
                        <button
                            type="button"
                            wire:click="setAccountTab('settings')"
                            class="rounded-full px-3.5 py-1.5 transition {{ $accountTab === 'settings' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            Pengaturan
                        </button>
                    </div>
                @endif
            </div>

            @if ($workspaceMode === 'account')
                <section class="rounded-[2rem] border border-white/90 bg-white/90 p-5 shadow-xl shadow-blue-950/5 backdrop-blur sm:p-7">
                    @if ($profileStatus !== '')
                        <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">
                            {{ $profileStatus }}
                        </div>
                    @endif
                    @if ($profileError !== '')
                        <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700">
                            {{ $profileError }}
                        </div>
                    @endif

                    @if ($accountTab === 'profile')
                        <div class="grid gap-6 lg:grid-cols-12">
                            <div class="rounded-2xl border border-blue-100 bg-gradient-to-br from-blue-50 to-indigo-50/70 p-5 lg:col-span-5">
                                <div class="flex items-center gap-3.5">
                                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-600 text-base font-extrabold text-white shadow-sm">
                                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}
                                    </span>
                                    <div>
                                        <div class="text-sm font-extrabold text-slate-900">{{ auth()->user()->name }}</div>
                                        <div class="text-xs text-slate-500">{{ auth()->user()->email }}</div>
                                    </div>
                                </div>

                                <div class="mt-5 grid grid-cols-2 gap-2.5 text-xs">
                                    <div class="rounded-xl border border-white bg-white/80 p-3">
                                        <div class="text-[10px] font-semibold uppercase text-slate-400">Peran</div>
                                        <div class="mt-0.5 font-bold text-blue-700">{{ $isConsultant ? 'Konsultan' : 'Pasien' }}</div>
                                    </div>
                                    <div class="rounded-xl border border-white bg-white/80 p-3">
                                        <div class="text-[10px] font-semibold uppercase text-slate-400">Sesi Saya</div>
                                        <div class="mt-0.5 font-bold text-slate-900">{{ $userSessionCount }} Sesi</div>
                                    </div>
                                </div>
                            </div>

                            <form wire:submit="saveProfile" class="space-y-4 lg:col-span-7">
                                <div>
                                    <h2 class="text-base font-extrabold text-slate-900">Informasi Profil</h2>
                                    <p class="text-xs text-slate-500">Perubahan nama langsung tampil di header & catatan sesi.</p>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700">Nama Lengkap</label>
                                    <input
                                        type="text"
                                        wire:model="profileName"
                                        class="mt-1.5 w-full rounded-2xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-blue-600 focus:outline-none"
                                    >
                                    @error('profileName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700">Email Terdaftar</label>
                                    <input
                                        type="email"
                                        value="{{ auth()->user()->email }}"
                                        disabled
                                        class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-slate-100 px-4 py-2.5 text-sm text-slate-500"
                                    >
                                </div>

                                <button
                                    type="submit"
                                    class="rounded-full bg-slate-900 px-6 py-2.5 text-xs font-bold text-white transition hover:bg-blue-600"
                                >
                                    Simpan Profil
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="grid gap-6 lg:grid-cols-12">
                            <form wire:submit="savePreferences" class="space-y-4 rounded-2xl border border-slate-200/80 bg-white p-5 lg:col-span-6">
                                <h2 class="text-base font-extrabold text-slate-900">Preferensi Konsultasi</h2>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700">Mode Default Saat Masuk</label>
                                    <select
                                        wire:model="prefDefaultMode"
                                        class="mt-1.5 w-full rounded-2xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-blue-600 focus:outline-none"
                                    >
                                        <option value="agent">Konsultasi Agent AI</option>
                                        <option value="catalog">Panduan Mandiri (Tanpa AI)</option>
                                    </select>
                                </div>

                                <label class="flex cursor-pointer items-center justify-between rounded-2xl border border-slate-200/70 bg-slate-50/70 px-4 py-3 text-xs">
                                    <span class="font-semibold text-slate-700">Tampilkan banner peringatan Red Flag HIGH</span>
                                    <input type="checkbox" wire:model="prefRedFlagBanner" class="h-4 w-4 rounded border-slate-300 text-blue-600">
                                </label>

                                <label class="flex cursor-pointer items-center justify-between rounded-2xl border border-slate-200/70 bg-slate-50/70 px-4 py-3 text-xs">
                                    <span class="font-semibold text-slate-700">Sertakan timestamp saat Salin Ringkasan</span>
                                    <input type="checkbox" wire:model="prefIncludeTimestamps" class="h-4 w-4 rounded border-slate-300 text-blue-600">
                                </label>

                                <button
                                    type="submit"
                                    class="rounded-full bg-blue-600 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-blue-700"
                                >
                                    Simpan Pengaturan
                                </button>
                            </form>

                            <form wire:submit="updatePassword" class="space-y-4 rounded-2xl border border-slate-200/80 bg-white p-5 lg:col-span-6">
                                <h2 class="text-base font-extrabold text-slate-900">Ganti Password</h2>

                                @if ($passwordStatus !== '')
                                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-xs font-semibold text-emerald-800">
                                        {{ $passwordStatus }}
                                    </div>
                                @endif
                                @if ($passwordError !== '')
                                    <div class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-2 text-xs font-semibold text-red-700">
                                        {{ $passwordError }}
                                    </div>
                                @endif

                                <div>
                                    <label class="block text-xs font-bold text-slate-700">Password Saat Ini</label>
                                    <input
                                        type="password"
                                        wire:model="currentPassword"
                                        class="mt-1.5 w-full rounded-2xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-blue-600 focus:outline-none"
                                    >
                                    @error('currentPassword') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div class="grid gap-3 sm:grid-cols-2">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700">Password Baru</label>
                                        <input
                                            type="password"
                                            wire:model="newPassword"
                                            class="mt-1.5 w-full rounded-2xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-blue-600 focus:outline-none"
                                        >
                                        @error('newPassword') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700">Konfirmasi</label>
                                        <input
                                            type="password"
                                            wire:model="newPassword_confirmation"
                                            class="mt-1.5 w-full rounded-2xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-blue-600 focus:outline-none"
                                        >
                                    </div>
                                </div>

                                <button
                                    type="submit"
                                    class="rounded-full bg-slate-900 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-blue-600"
                                >
                                    Perbarui Password
                                </button>
                            </form>
                        </div>
                    @endif
                </section>
            @elseif ($workspaceMode === 'agent')
                @if ($agentTab === 'chat')
                    <section class="rounded-[2rem] border border-white/90 bg-white/90 p-5 shadow-xl shadow-blue-950/5 backdrop-blur sm:p-7">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                            <div class="flex flex-wrap items-center gap-2">
                                @php
                                    $badgeClass = match ($urgencyLevel) {
                                        'HIGH' => 'bg-red-50 text-red-700 border-red-200',
                                        'MEDIUM' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    };
                                @endphp
                                <span class="rounded-full border px-3 py-1 text-xs font-semibold {{ $badgeClass }}">
                                    {{ $urgencyLevel }} — {{ $urgencyLabel }}
                                </span>
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-600">
                                    {{ $status }}
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                @if ($summaryText !== '')
                                    <button
                                        type="button"
                                        x-data="{ copied: false }"
                                        x-on:click="navigator.clipboard.writeText(@js($summaryText)); copied = true; setTimeout(() => copied = false, 2000)"
                                        class="rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                    >
                                        <span x-show="!copied">Salin Ringkasan</span>
                                        <span x-show="copied" class="text-emerald-700">Tersalin</span>
                                    </button>
                                @endif

                                @if (! $isConsultant)
                                    <button
                                        type="button"
                                        wire:click="newSession"
                                        class="rounded-full border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                    >
                                        Sesi Baru
                                    </button>
                                @endif

                                @if ($consultationId && $status !== 'ESCALATED' && ! $isConsultant)
                                    <button
                                        type="button"
                                        wire:click="escalateConsultation"
                                        class="rounded-full bg-blue-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-blue-700"
                                    >
                                        Eskalasi ke Konsultan
                                    </button>
                                @endif
                            </div>
                        </div>

                        @if ($urgencyLevel === 'HIGH' && $prefRedFlagBanner)
                            <div class="mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs leading-relaxed text-red-800">
                                <strong>Perhatian Tanda Bahaya:</strong> Segera menuju IGD atau hubungi layanan darurat terdekat, jangan hanya menunggu balasan pesan.
                            </div>
                        @endif

                        @if (! $isConsultant)
                            <div class="mt-4 flex flex-wrap items-center gap-2">
                                <span class="text-[11px] font-medium text-slate-500">Contoh cepat:</span>
                                <button type="button" wire:click="setQuickSymptom('Demam ringan dan badan lemas sejak pagi')" class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs text-slate-700 hover:border-blue-300 hover:bg-blue-50">
                                    Demam ringan
                                </button>
                                <button type="button" wire:click="setQuickSymptom('Pusing dan sedikit mual setelah kurang tidur')" class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs text-slate-700 hover:border-blue-300 hover:bg-blue-50">
                                    Pusing & mual
                                </button>
                                <button type="button" wire:click="setQuickSymptom('Sesak napas dan nyeri dada mendadak')" class="rounded-full border border-red-200 bg-red-50 px-3 py-1 text-xs text-red-700 hover:bg-red-100">
                                    Uji Red Flag
                                </button>
                            </div>
                        @endif

                        <div class="mt-4 h-[410px] space-y-3 overflow-y-auto rounded-2xl border border-slate-100 bg-slate-50/75 p-4 sm:p-5">
                            @forelse ($messages as $msg)
                                @php
                                    $bubbleStyle = match ($msg->sender_role) {
                                        'user' => 'ml-auto max-w-[82%] bg-blue-600 text-white rounded-2xl rounded-tr-sm',
                                        'consultant' => 'mr-auto max-w-[88%] border border-blue-200 bg-blue-50 text-slate-900 rounded-2xl rounded-tl-sm',
                                        default => 'mr-auto max-w-[88%] border border-slate-200 bg-white text-slate-800 rounded-2xl rounded-tl-sm',
                                    };
                                @endphp
                                <div class="px-4 py-3 text-sm shadow-sm {{ $bubbleStyle }}">
                                    <div class="mb-1 flex items-center justify-between gap-4 text-[10px] font-semibold uppercase tracking-wide opacity-75">
                                        <span>{{ $msg->sender_role === 'user' ? 'Pasien' : ($msg->sender_role === 'consultant' ? 'Konsultan' : 'CekSehat AI') }}</span>
                                        @if ($msg->urgency_tag)
                                            <span>{{ $msg->urgency_tag }}</span>
                                        @endif
                                    </div>
                                    <div class="whitespace-pre-line leading-relaxed">{{ $msg->content }}</div>
                                </div>
                            @empty
                                <div class="flex h-full flex-col items-center justify-center text-center">
                                    <p class="text-sm font-semibold text-slate-700">
                                        {{ $isConsultant ? 'Pilih sesi dari tab Antrean' : 'Ceritakan keluhan awal yang dirasakan' }}
                                    </p>
                                    <p class="mt-1 max-w-md text-xs text-slate-500">
                                        {{ $isConsultant ? 'Sesi berstatus ESCALATED menunggu balasan Anda.' : 'Sistem akan menilai tingkat urgensi dan memberi langkah pencegahan awal.' }}
                                    </p>
                                </div>
                            @endforelse

                            <div wire:loading wire:target="sendSymptom" class="mr-auto max-w-[70%] rounded-2xl border border-slate-200 bg-white px-4 py-3 text-xs text-slate-500">
                                Menganalisis gejala dan menyusun panduan preventif...
                            </div>
                        </div>

                        @if (! $isConsultant)
                            <form wire:submit="sendSymptom" class="mt-4 flex gap-2">
                                <input
                                    type="text"
                                    wire:model="symptom"
                                    class="flex-1 rounded-full border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-blue-600 focus:outline-none"
                                    placeholder="Contoh: demam 38C sejak malam, tenggorokan agak gatal..."
                                >
                                <button
                                    type="submit"
                                    wire:loading.attr="disabled"
                                    class="rounded-full bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-600 disabled:opacity-60"
                                >
                                    <span wire:loading.remove wire:target="sendSymptom">Kirim</span>
                                    <span wire:loading wire:target="sendSymptom">...</span>
                                </button>
                            </form>
                            @error('symptom') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        @endif

                        @if ($isConsultant && $consultationId)
                            <form wire:submit="replyAsConsultant" class="mt-4 rounded-2xl border border-blue-200 bg-blue-50/75 p-4">
                                <label class="block text-xs font-semibold text-blue-900">
                                    Balasan Konsultan (Otomatis mengubah status menjadi RESOLVED)
                                </label>
                                <div class="mt-2 flex gap-2">
                                    <input
                                        type="text"
                                        wire:model="consultantReply"
                                        class="flex-1 rounded-full border border-blue-300 bg-white px-4 py-2 text-sm focus:border-blue-600 focus:outline-none"
                                        placeholder="Tulis arahan lanjutan atau rekomendasi pemeriksaan..."
                                    >
                                    <button
                                        type="submit"
                                        wire:loading.attr="disabled"
                                        class="rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-600 disabled:opacity-60"
                                    >
                                        Kirim & Selesaikan
                                    </button>
                                </div>
                                @error('consultantReply') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </form>
                        @endif
                    </section>
                @elseif ($agentTab === 'queue')
                    <section class="rounded-[2rem] border border-white/90 bg-white/90 p-5 shadow-xl shadow-blue-950/5 backdrop-blur sm:p-7">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="text-base font-extrabold text-slate-900">
                                {{ $isConsultant ? 'Antrean Konsultasi' : 'Riwayat Konsultasi' }}
                            </h2>

                            @if ($isConsultant)
                                <div class="inline-flex rounded-full bg-slate-100 p-1 text-[11px] font-semibold">
                                    <button type="button" wire:click="setQueueFilter('ALL')" class="rounded-full px-3 py-1 {{ $queueFilter === 'ALL' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600' }}">
                                        Semua ({{ $queueCounts['ALL'] }})
                                    </button>
                                    <button type="button" wire:click="setQueueFilter('ESCALATED')" class="rounded-full px-3 py-1 {{ $queueFilter === 'ESCALATED' ? 'bg-white text-amber-700 shadow-sm' : 'text-slate-600' }}">
                                        Antre ({{ $queueCounts['ESCALATED'] }})
                                    </button>
                                    <button type="button" wire:click="setQueueFilter('RESOLVED')" class="rounded-full px-3 py-1 {{ $queueFilter === 'RESOLVED' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600' }}">
                                        Selesai ({{ $queueCounts['RESOLVED'] }})
                                    </button>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            @forelse ($consultations as $item)
                                <button
                                    type="button"
                                    wire:click="openConsultation({{ $item->id }})"
                                    class="rounded-2xl border p-4 text-left transition {{ $consultationId === $item->id ? 'border-blue-500 bg-blue-50/80' : 'border-slate-200 bg-white hover:border-blue-200' }}"
                                >
                                    <div class="truncate text-sm font-bold text-slate-900">{{ $item->title }}</div>
                                    <div class="mt-2 flex items-center justify-between text-xs text-slate-500">
                                        <span>{{ $item->urgency_level }}</span>
                                        <span class="font-semibold {{ $item->status === 'ESCALATED' ? 'text-amber-700' : ($item->status === 'RESOLVED' ? 'text-emerald-700' : 'text-slate-500') }}">
                                            {{ $item->status }}
                                        </span>
                                    </div>
                                </button>
                            @empty
                                <p class="col-span-2 py-8 text-center text-sm text-slate-500">
                                    {{ $isConsultant ? 'Tidak ada sesi di filter ini.' : 'Belum ada riwayat sesi.' }}
                                </p>
                            @endforelse
                        </div>
                    </section>
                @else
                    <section class="rounded-[2rem] border border-white/90 bg-white/90 p-5 shadow-xl shadow-blue-950/5 backdrop-blur sm:p-7">
                        <h2 class="text-base font-extrabold text-slate-900">Panduan Pencegahan Cepat</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            @foreach ($guides as $guide)
                                <div class="rounded-2xl border border-slate-200/80 bg-white p-4">
                                    <div class="text-sm font-bold text-slate-900">{{ $guide->title }}</div>
                                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ $guide->prevention_steps }}</p>
                                    <p class="mt-2 text-[11px] font-semibold text-red-700">Red flags: {{ $guide->red_flags }}</p>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            @else
                @if ($catalogTab === 'conditions')
                    <section class="rounded-[2rem] border border-white/90 bg-white/90 p-5 shadow-xl shadow-blue-950/5 backdrop-blur sm:p-7">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-lg font-extrabold text-slate-900">Katalog Kondisi & Dukungan Rumah</h2>
                                <p class="text-xs text-slate-500">Panduan lokal siap pakai tanpa AI.</p>
                            </div>
                            <input
                                type="text"
                                wire:model.live.debounce.200ms="catalogSearch"
                                class="w-full rounded-full border border-slate-300 bg-white px-4 py-2 text-xs focus:border-blue-600 focus:outline-none sm:w-56"
                                placeholder="Cari demam, diare, keseleo..."
                            >
                        </div>

                        <div class="mt-4 flex flex-wrap items-center gap-1.5">
                            @foreach (['ALL' => 'Semua', 'LOW' => 'LOW', 'MEDIUM' => 'MEDIUM', 'HIGH' => 'HIGH'] as $lvl => $label)
                                <button
                                    type="button"
                                    wire:click="setCatalogUrgencyFilter('{{ $lvl }}')"
                                    class="rounded-full border px-3 py-1 text-[11px] font-semibold transition {{ $catalogUrgencyFilter === $lvl ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}"
                                >
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>

                        <div class="mt-3 flex flex-wrap gap-2">
                            @forelse ($conditions as $cond)
                                <button
                                    type="button"
                                    wire:click="selectCondition('{{ $cond['slug'] }}')"
                                    class="rounded-full border px-3.5 py-2 text-xs font-semibold transition {{ $activeCondition['slug'] === $cond['slug'] ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
                                >
                                    {{ $cond['title'] }}
                                </button>
                            @empty
                                <p class="py-4 text-xs text-slate-500">Tidak ada kondisi yang cocok.</p>
                            @endforelse
                        </div>

                        @if (! empty($activeCondition))
                            <div class="mt-6 space-y-5 border-t border-slate-100 pt-5">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div class="max-w-xl">
                                        <div class="flex items-center gap-2">
                                            <h3 class="text-base font-bold text-slate-900">{{ $activeCondition['title'] }}</h3>
                                            <span class="rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-[10px] font-bold text-blue-700">
                                                {{ $activeCondition['urgency'] }}
                                            </span>
                                        </div>
                                        <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $activeCondition['summary'] }}</p>
                                    </div>

                                    <div class="flex flex-wrap gap-2">
                                        @if ($conditionSummaryText !== '')
                                            <button
                                                type="button"
                                                x-data="{ copied: false }"
                                                x-on:click="navigator.clipboard.writeText(@js($conditionSummaryText)); copied = true; setTimeout(() => copied = false, 2000)"
                                                class="rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                            >
                                                <span x-show="!copied">Salin Panduan</span>
                                                <span x-show="copied" class="text-emerald-700">Tersalin</span>
                                            </button>
                                        @endif
                                        @if (! $isConsultant)
                                            <button
                                                type="button"
                                                wire:click="consultConditionWithAgent('{{ $activeCondition['title'] }}')"
                                                class="rounded-full bg-slate-900 px-4 py-1.5 text-xs font-semibold text-white hover:bg-blue-600"
                                            >
                                                Tanya Agent AI
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                <div>
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Langkah Awal (0–15 Menit)</h4>
                                    <ul class="mt-2 space-y-1.5 text-sm text-slate-700">
                                        @foreach ($activeCondition['first_steps'] as $step)
                                            <li class="flex items-start gap-2">
                                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600"></span>
                                                <span>{{ $step }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="grid gap-3 sm:grid-cols-2">
                                    @foreach ($activeCondition['home_supports'] as $support)
                                        <div class="rounded-2xl border border-slate-200/80 bg-white p-4">
                                            <div class="text-xs font-bold text-slate-900">{{ $support['name'] }}</div>
                                            <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ $support['prep'] }}</p>
                                            <p class="mt-2 text-[11px] font-medium text-amber-800">Catatan: {{ $support['caution'] }}</p>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="grid gap-3 sm:grid-cols-2">
                                    <div class="rounded-2xl border border-slate-200/80 bg-white p-4">
                                        <h4 class="text-xs font-bold text-slate-900">Yang Sebaiknya Dihindari</h4>
                                        <ul class="mt-2 space-y-1 text-xs text-slate-600">
                                            @foreach ($activeCondition['avoid'] as $avoidItem)
                                                <li>• {{ $avoidItem }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="rounded-2xl border border-red-200 bg-red-50 p-4">
                                        <h4 class="text-xs font-bold text-red-800">Kapan Wajib ke IGD / Faskes</h4>
                                        <p class="mt-2 text-xs leading-relaxed text-red-700">{{ $activeCondition['red_flags'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </section>
                @else
                    <section
                        class="rounded-[2rem] border border-white/90 bg-white/90 p-5 shadow-xl shadow-blue-950/5 backdrop-blur sm:p-7"
                        x-data="{
                            total: {{ count($emergencyKit) }},
                            checked: JSON.parse(localStorage.getItem('ceksehat_kit_v1') || '{}'),
                            toggle(id) {
                                this.checked[id] = !this.checked[id];
                                localStorage.setItem('ceksehat_kit_v1', JSON.stringify(this.checked));
                            },
                            resetKit() {
                                this.checked = {};
                                localStorage.removeItem('ceksehat_kit_v1');
                            },
                            get doneCount() {
                                return Object.values(this.checked).filter(Boolean).length;
                            },
                            get pct() {
                                return this.total ? Math.round((this.doneCount / this.total) * 100) : 0;
                            }
                        }"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <h2 class="text-base font-extrabold text-slate-900">Checklist Kit Darurat Mandiri</h2>
                                <p class="text-xs text-slate-500">Tersimpan otomatis di browser (<span x-text="doneCount"></span>/{{ count($emergencyKit) }})</p>
                            </div>
                            <button
                                type="button"
                                @click="resetKit()"
                                class="rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-medium text-slate-600 hover:bg-slate-50"
                            >
                                Reset
                            </button>
                        </div>

                        <div class="mt-4 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-blue-600 transition-all duration-300" :style="`width: ${pct}%`"></div>
                        </div>

                        <div class="mt-5 grid gap-3 sm:grid-cols-2">
                            @foreach ($emergencyKit as $kit)
                                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 transition hover:border-blue-200">
                                    <input
                                        type="checkbox"
                                        :checked="!!checked['{{ $kit['id'] }}']"
                                        @change="toggle('{{ $kit['id'] }}')"
                                        class="mt-0.5 h-4 w-4 rounded border-slate-300 text-blue-600"
                                    >
                                    <div>
                                        <div class="text-xs font-bold text-slate-900" :class="checked['{{ $kit['id'] }}'] ? 'line-through opacity-60' : ''">
                                            {{ $kit['label'] }}
                                        </div>
                                        <div class="mt-0.5 text-[11px] text-slate-500">{{ $kit['note'] }}</div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endif
        @endguest
    </main>
</div>
