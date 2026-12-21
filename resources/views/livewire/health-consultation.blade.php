<div class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    {{-- Header --}}
    <header class="sticky top-0 z-20 border-b border-slate-200/80 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
            <div class="flex items-center gap-3">
                <a
                    href="{{ route('landing') }}"
                    class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900"
                >
                    ← Beranda
                </a>
                <div class="flex items-center gap-2.5">
                    <span class="hidden h-8 w-8 items-center justify-center rounded-xl bg-blue-600 text-xs font-extrabold text-white sm:flex">
                        CS
                    </span>
                    <div>
                        <h1 class="text-sm font-bold leading-tight tracking-tight text-slate-900 sm:text-base">CekSehat Triage</h1>
                        <p class="hidden text-[11px] text-slate-500 sm:block">Edukasi gejala awal, panduan mandiri & eskalasi konsultan</p>
                    </div>
                </div>
            </div>

            @auth
                <div class="flex items-center gap-2.5">
                    <span class="hidden rounded-full border border-blue-100 bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700 sm:inline">
                        {{ $isConsultant ? 'Konsultan' : 'Pasien' }} • {{ auth()->user()->name }}
                    </span>
                    <button
                        type="button"
                        wire:click="logout"
                        class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-100"
                    >
                        Keluar
                    </button>
                </div>
            @endauth
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-6 sm:px-6">
        @guest
            <div class="mx-auto grid max-w-5xl items-stretch gap-6 py-4 lg:grid-cols-12">
                <div class="flex flex-col justify-between rounded-3xl border border-blue-100 bg-gradient-to-br from-blue-600 to-blue-700 p-7 text-white shadow-sm lg:col-span-5">
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight">Ruang Triase & Konsultasi</h2>
                        <p class="mt-2 text-sm leading-relaxed text-blue-100">
                            Masuk untuk melanjutkan riwayat gejala atau daftar akun pasien baru dengan perlindungan sesi dan pembatasan percobaan masuk.
                        </p>

                        <ul class="mt-6 space-y-3 text-xs text-blue-50">
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1 h-2 w-2 rounded-full bg-emerald-300"></span>
                                <span>Password di-hash aman & validasi minimal 8 karakter.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1 h-2 w-2 rounded-full bg-emerald-300"></span>
                                <span>Rate limiting anti brute-force pada form masuk & daftar.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1 h-2 w-2 rounded-full bg-emerald-300"></span>
                                <span>Isolasi data riwayat per akun; peran konsultan terkunci di server.</span>
                            </li>
                        </ul>
                    </div>

                    <p class="mt-8 border-t border-white/15 pt-4 text-[11px] text-blue-100">
                        Catatan: Edukasi awal & triase preventif, bukan pengganti diagnosis dokter.
                    </p>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 lg:col-span-7" x-data="{ showPass: false }">
                    <div class="grid grid-cols-2 rounded-xl bg-slate-100 p-1">
                        <button
                            type="button"
                            wire:click="switchAuthMode('login')"
                            class="rounded-lg py-2 text-xs font-semibold transition {{ $authMode === 'login' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            Masuk
                        </button>
                        <button
                            type="button"
                            wire:click="switchAuthMode('register')"
                            class="rounded-lg py-2 text-xs font-semibold transition {{ $authMode === 'register' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            Daftar Akun
                        </button>
                    </div>

                    @if ($authError !== '')
                        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs font-medium text-red-700">
                            {{ $authError }}
                        </div>
                    @endif

                    @if (app()->environment(['local', 'testing']))
                        <div class="mt-4 rounded-2xl border border-slate-200 bg-slate-50 p-3">
                            <p class="text-[11px] font-semibold text-slate-600">Akses Demo Cepat (Local/Testing)</p>
                            <div class="mt-2 grid grid-cols-2 gap-2">
                                <button
                                    type="button"
                                    wire:click="loginDemo('pasien@demo.id')"
                                    class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-700"
                                >
                                    Demo Pasien
                                </button>
                                <button
                                    type="button"
                                    wire:click="loginDemo('konsultan@demo.id')"
                                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100"
                                >
                                    Demo Konsultan
                                </button>
                            </div>
                        </div>
                    @endif

                    @if ($authMode === 'login')
                        <form wire:submit="login" class="mt-5 space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700">Email</label>
                                <input
                                    type="email"
                                    wire:model="email"
                                    autocomplete="email"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none"
                                    placeholder="nama@email.com"
                                >
                                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <div class="flex items-center justify-between">
                                    <label class="block text-xs font-semibold text-slate-700">Password</label>
                                    <button type="button" @click="showPass = !showPass" class="text-[11px] font-medium text-blue-600 hover:underline">
                                        <span x-show="!showPass">Tampilkan</span>
                                        <span x-show="showPass">Sembunyikan</span>
                                    </button>
                                </div>
                                <input
                                    :type="showPass ? 'text' : 'password'"
                                    wire:model="password"
                                    autocomplete="current-password"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none"
                                    placeholder="Masukkan password"
                                >
                                @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="w-full rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 disabled:opacity-60"
                            >
                                Masuk ke Konsultasi
                            </button>
                        </form>
                    @else
                        <form wire:submit="register" class="mt-5 space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700">Nama Lengkap</label>
                                <input
                                    type="text"
                                    wire:model="name"
                                    autocomplete="name"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none"
                                    placeholder="Nama sesuai identitas"
                                >
                                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700">Email</label>
                                <input
                                    type="email"
                                    wire:model="email"
                                    autocomplete="email"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none"
                                    placeholder="nama@email.com"
                                >
                                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700">Password (min. 8)</label>
                                    <input
                                        :type="showPass ? 'text' : 'password'"
                                        wire:model="password"
                                        autocomplete="new-password"
                                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none"
                                        placeholder="Minimal 8 karakter"
                                    >
                                    @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700">Konfirmasi Password</label>
                                    <input
                                        :type="showPass ? 'text' : 'password'"
                                        wire:model="password_confirmation"
                                        autocomplete="new-password"
                                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none"
                                        placeholder="Ulangi password"
                                    >
                                </div>
                            </div>

                            <button type="button" @click="showPass = !showPass" class="text-[11px] font-medium text-blue-600 hover:underline">
                                <span x-show="!showPass">Tampilkan password</span>
                                <span x-show="showPass">Sembunyikan password</span>
                            </button>

                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="w-full rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 disabled:opacity-60"
                            >
                                Daftar & Mulai Konsultasi
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @else
            {{-- Switcher Mode Kerja: Agent AI vs Katalog Mandiri --}}
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                <div class="inline-flex rounded-xl bg-slate-100 p-1">
                    <button
                        type="button"
                        wire:click="setWorkspaceMode('agent')"
                        class="rounded-lg px-4 py-2 text-xs font-semibold transition {{ $workspaceMode === 'agent' ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                    >
                        Konsultasi Agent AI
                    </button>
                    <button
                        type="button"
                        wire:click="setWorkspaceMode('catalog')"
                        class="rounded-lg px-4 py-2 text-xs font-semibold transition {{ $workspaceMode === 'catalog' ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                    >
                        Panduan Mandiri (Tanpa AI)
                    </button>
                </div>

                <div class="flex items-center gap-2 text-xs text-slate-500">
                    <span class="h-2 w-2 rounded-full {{ $workspaceMode === 'agent' ? 'bg-blue-600' : 'bg-emerald-500' }}"></span>
                    <span>
                        {{ $workspaceMode === 'agent' ? 'Triase server-side + AI preventif + antrean konsultan' : 'Katalog lokal siap pakai (6 kondisi) + kit darurat tersimpan' }}
                    </span>
                </div>
            </div>

            @if ($workspaceMode === 'agent')
                <div class="grid gap-6 lg:grid-cols-12">
                    {{-- Ruang Chat Utama --}}
                    <section class="lg:col-span-8">
                        <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
                            {{-- Strip Status Triase --}}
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
                                            class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50"
                                        >
                                            <span x-show="!copied">Salin Ringkasan</span>
                                            <span x-show="copied" class="text-emerald-700">Tersalin</span>
                                        </button>
                                    @endif

                                    @if (! $isConsultant)
                                        <button
                                            type="button"
                                            wire:click="newSession"
                                            class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50"
                                        >
                                            Sesi Baru
                                        </button>
                                    @endif

                                    @if ($consultationId && $status !== 'ESCALATED' && ! $isConsultant)
                                        <button
                                            type="button"
                                            wire:click="escalateConsultation"
                                            class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-700"
                                        >
                                            Eskalasi ke Konsultan
                                        </button>
                                    @endif
                                </div>
                            </div>

                            @if ($urgencyLevel === 'HIGH')
                                <div class="mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs leading-relaxed text-red-800">
                                    <strong>Perhatian Tanda Bahaya:</strong> Gejala yang terdeteksi berisiko tinggi. Segera menuju IGD atau fasilitas kesehatan terdekat, jangan hanya menunggu balasan pesan.
                                </div>
                            @endif

                            @if (! $isConsultant)
                                <div class="mt-4 flex flex-wrap items-center gap-2">
                                    <span class="text-[11px] font-medium text-slate-400">Contoh cepat:</span>
                                    <button type="button" wire:click="setQuickSymptom('Demam ringan dan badan lemas sejak pagi')" class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs text-slate-700 transition hover:border-blue-300 hover:bg-blue-50">
                                        Demam ringan
                                    </button>
                                    <button type="button" wire:click="setQuickSymptom('Pusing dan sedikit mual setelah kurang tidur')" class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs text-slate-700 transition hover:border-blue-300 hover:bg-blue-50">
                                        Pusing & mual
                                    </button>
                                    <button type="button" wire:click="setQuickSymptom('Sesak napas dan nyeri dada mendadak')" class="rounded-full border border-red-200 bg-red-50 px-3 py-1 text-xs text-red-700 transition hover:bg-red-100">
                                        Uji Red Flag
                                    </button>
                                </div>
                            @endif

                            <div class="mt-4 max-h-[420px] space-y-3 overflow-y-auto rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                                @forelse ($messages as $msg)
                                    @php
                                        $bubbleStyle = match ($msg->sender_role) {
                                            'user' => 'ml-auto max-w-[82%] bg-blue-600 text-white rounded-2xl rounded-tr-sm',
                                            'consultant' => 'mr-auto max-w-[90%] border border-blue-200 bg-blue-50 text-slate-900 rounded-2xl rounded-tl-sm',
                                            default => 'mr-auto max-w-[90%] border border-slate-200 bg-white text-slate-800 rounded-2xl rounded-tl-sm',
                                        };
                                    @endphp
                                    <div class="px-4 py-3 text-sm shadow-sm {{ $bubbleStyle }}">
                                        <div class="mb-1 flex items-center justify-between gap-4 text-[10px] font-semibold uppercase tracking-wide opacity-75">
                                            <span>
                                                {{ $msg->sender_role === 'user' ? 'Pasien' : ($msg->sender_role === 'consultant' ? 'Konsultan' : 'CekSehat AI') }}
                                            </span>
                                            @if ($msg->urgency_tag)
                                                <span>{{ $msg->urgency_tag }}</span>
                                            @endif
                                        </div>
                                        <div class="whitespace-pre-line leading-relaxed">{{ $msg->content }}</div>
                                    </div>
                                @empty
                                    <div class="py-12 text-center">
                                        <p class="text-sm font-medium text-slate-700">
                                            {{ $isConsultant ? 'Pilih sesi dari antrean di sebelah kanan' : 'Ceritakan keluhan awal yang dirasakan' }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $isConsultant ? 'Sesi berstatus ESCALATED membutuhkan arahan lanjutan.' : 'Sistem akan menilai tingkat urgensi dan memberi langkah pencegahan awal.' }}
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
                                        class="flex-1 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-blue-600 focus:outline-none"
                                        placeholder="Contoh: demam 38C sejak malam, tenggorokan agak gatal..."
                                    >
                                    <button
                                        type="submit"
                                        wire:loading.attr="disabled"
                                        class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:opacity-60"
                                    >
                                        <span wire:loading.remove wire:target="sendSymptom">Kirim</span>
                                        <span wire:loading wire:target="sendSymptom">...</span>
                                    </button>
                                </form>
                                @error('symptom') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            @endif

                            @if ($isConsultant && $consultationId)
                                <form wire:submit="replyAsConsultant" class="mt-4 rounded-2xl border border-blue-200 bg-blue-50/70 p-4">
                                    <label class="block text-xs font-semibold text-blue-900">
                                        Balasan Konsultan (Otomatis mengubah status menjadi RESOLVED)
                                    </label>
                                    <div class="mt-2 flex gap-2">
                                        <input
                                            type="text"
                                            wire:model="consultantReply"
                                            class="flex-1 rounded-xl border border-blue-300 bg-white px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none"
                                            placeholder="Tulis arahan lanjutan atau rekomendasi pemeriksaan..."
                                        >
                                        <button
                                            type="submit"
                                            wire:loading.attr="disabled"
                                            class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-slate-800 disabled:opacity-60"
                                        >
                                            Kirim & Selesaikan
                                        </button>
                                    </div>
                                    @error('consultantReply') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </form>
                            @endif
                        </div>
                    </section>

                    {{-- Sidebar: Antrean / Riwayat & Panduan --}}
                    <aside class="space-y-4 lg:col-span-4">
                        <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
                            <div class="flex items-center justify-between">
                                <h2 class="text-sm font-bold text-slate-900">
                                    {{ $isConsultant ? 'Antrean Konsultasi' : 'Riwayat Konsultasi' }}
                                </h2>
                                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600">
                                    {{ $consultations->count() }}
                                </span>
                            </div>

                            @if ($isConsultant)
                                <div class="mt-3 grid grid-cols-3 gap-1 rounded-xl bg-slate-100 p-1 text-[11px] font-semibold">
                                    <button
                                        type="button"
                                        wire:click="setQueueFilter('ALL')"
                                        class="rounded-lg py-1.5 transition {{ $queueFilter === 'ALL' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                                    >
                                        Semua ({{ $queueCounts['ALL'] }})
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="setQueueFilter('ESCALATED')"
                                        class="rounded-lg py-1.5 transition {{ $queueFilter === 'ESCALATED' ? 'bg-white text-amber-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                                    >
                                        Antre ({{ $queueCounts['ESCALATED'] }})
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="setQueueFilter('RESOLVED')"
                                        class="rounded-lg py-1.5 transition {{ $queueFilter === 'RESOLVED' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}"
                                    >
                                        Selesai ({{ $queueCounts['RESOLVED'] }})
                                    </button>
                                </div>
                            @endif

                            <div class="mt-3 max-h-72 space-y-2 overflow-y-auto pr-1">
                                @forelse ($consultations as $item)
                                    <button
                                        type="button"
                                        wire:click="openConsultation({{ $item->id }})"
                                        class="w-full rounded-xl border px-3.5 py-2.5 text-left transition {{ $consultationId === $item->id ? 'border-blue-500 bg-blue-50/70' : 'border-slate-200 hover:bg-slate-50' }}"
                                    >
                                        <div class="truncate text-xs font-semibold text-slate-900">{{ $item->title }}</div>
                                        <div class="mt-1 flex items-center justify-between text-[11px] text-slate-500">
                                            <span>{{ $item->urgency_level }}</span>
                                            <span class="font-medium {{ $item->status === 'ESCALATED' ? 'text-amber-700' : ($item->status === 'RESOLVED' ? 'text-emerald-700' : 'text-slate-500') }}">
                                                {{ $item->status }}
                                            </span>
                                        </div>
                                    </button>
                                @empty
                                    <p class="py-4 text-center text-xs text-slate-500">
                                        {{ $isConsultant ? 'Tidak ada sesi di filter ini.' : 'Belum ada riwayat sesi.' }}
                                    </p>
                                @endforelse
                            </div>
                        </div>

                        <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
                            <h2 class="text-sm font-bold text-slate-900">Panduan Pencegahan Cepat</h2>
                            <div class="mt-3 space-y-2.5">
                                @foreach ($guides as $guide)
                                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-3">
                                        <div class="text-xs font-semibold text-slate-900">{{ $guide->title }}</div>
                                        <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $guide->prevention_steps }}</p>
                                        <p class="mt-1.5 text-[11px] font-medium text-red-700">Red flags: {{ $guide->red_flags }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </aside>
                </div>
            @else
                {{-- Mode Katalog Mandiri (Tanpa AI) --}}
                <div class="grid gap-6 lg:grid-cols-12">
                    <section class="space-y-4 lg:col-span-8">
                        <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h2 class="text-lg font-bold text-slate-900">Katalog Kondisi & Dukungan Rumah</h2>
                                    <p class="text-xs text-slate-500">Data lokal siap pakai tanpa AI—cocok saat jauh dari RS atau sinyal tidak stabil.</p>
                                </div>
                                <input
                                    type="text"
                                    wire:model.live.debounce.200ms="catalogSearch"
                                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs focus:border-blue-600 focus:outline-none sm:w-56"
                                    placeholder="Cari demam, diare, keseleo..."
                                >
                            </div>

                            {{-- Filter Urgensi Katalog --}}
                            <div class="mt-4 flex flex-wrap items-center gap-1.5">
                                @foreach (['ALL' => 'Semua', 'LOW' => 'LOW', 'MEDIUM' => 'MEDIUM', 'HIGH' => 'HIGH'] as $lvl => $label)
                                    <button
                                        type="button"
                                        wire:click="setCatalogUrgencyFilter('{{ $lvl }}')"
                                        class="rounded-full border px-3 py-1 text-[11px] font-semibold transition {{ $catalogUrgencyFilter === $lvl ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100' }}"
                                    >
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>

                            {{-- Pilihan Kondisi --}}
                            <div class="mt-3 flex flex-wrap gap-2">
                                @forelse ($conditions as $cond)
                                    <button
                                        type="button"
                                        wire:click="selectCondition('{{ $cond['slug'] }}')"
                                        class="rounded-xl border px-3.5 py-2 text-xs font-semibold transition {{ $activeCondition['slug'] === $cond['slug'] ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100' }}"
                                    >
                                        {{ $cond['title'] }}
                                    </button>
                                @empty
                                    <p class="py-4 text-xs text-slate-500">Tidak ada kondisi yang cocok dengan pencarian atau filter ini.</p>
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
                                                    class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50"
                                                >
                                                    <span x-show="!copied">Salin Panduan</span>
                                                    <span x-show="copied" class="text-emerald-700">Tersalin</span>
                                                </button>
                                            @endif
                                            @if (! $isConsultant)
                                                <button
                                                    type="button"
                                                    wire:click="consultConditionWithAgent('{{ $activeCondition['title'] }}')"
                                                    class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-700"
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

                                    <div>
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Dukungan Rumah & Tradisional Aman</h4>
                                        <div class="mt-2.5 grid gap-3 sm:grid-cols-2">
                                            @foreach ($activeCondition['home_supports'] as $support)
                                                <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                                                    <div class="text-xs font-bold text-slate-900">{{ $support['name'] }}</div>
                                                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ $support['prep'] }}</p>
                                                    <p class="mt-2 text-[11px] font-medium text-amber-800">Catatan: {{ $support['caution'] }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="grid gap-3 sm:grid-cols-2">
                                        <div class="rounded-2xl border border-slate-200 bg-white p-4">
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
                        </div>
                    </section>

                    <aside
                        class="space-y-4 lg:col-span-4"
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
                        <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <h2 class="text-sm font-bold text-slate-900">Checklist Kit Darurat Mandiri</h2>
                                    <p class="text-[11px] text-slate-500">Tersimpan otomatis di browser (<span x-text="doneCount"></span>/{{ count($emergencyKit) }})</p>
                                </div>
                                <button
                                    type="button"
                                    @click="resetKit()"
                                    class="rounded-lg border border-slate-200 px-2.5 py-1 text-[11px] font-medium text-slate-600 hover:bg-slate-50"
                                >
                                    Reset
                                </button>
                            </div>

                            <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-blue-600 transition-all duration-300" :style="`width: ${pct}%`"></div>
                            </div>

                            <div class="mt-4 space-y-2.5">
                                @foreach ($emergencyKit as $kit)
                                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-3 transition hover:bg-slate-50">
                                        <input
                                            type="checkbox"
                                            :checked="!!checked['{{ $kit['id'] }}']"
                                            @change="toggle('{{ $kit['id'] }}')"
                                            class="mt-0.5 h-4 w-4 rounded border-slate-300 text-blue-600"
                                        >
                                        <div>
                                            <div class="text-xs font-semibold text-slate-900" :class="checked['{{ $kit['id'] }}'] ? 'line-through opacity-60' : ''">
                                                {{ $kit['label'] }}
                                            </div>
                                            <div class="text-[11px] text-slate-500">{{ $kit['note'] }}</div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="rounded-3xl border border-blue-200 bg-blue-50/70 p-5 text-xs leading-relaxed text-blue-900">
                            <strong>Butuh analisis lanjutan?</strong> Klik <strong>Tanya Agent AI</strong> di kartu kondisi untuk membawa konteks gejala ke ruang konsultasi atau eskalasi ke konsultan.
                        </div>
                    </aside>
                </div>
            @endif
        @endguest
    </main>
</div>
