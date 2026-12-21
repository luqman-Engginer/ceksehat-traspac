<div class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    {{-- Header --}}
    <header class="sticky top-0 z-20 border-b border-slate-200/80 bg-white/90 backdrop-blur">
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
                        <p class="hidden text-[11px] text-slate-500 sm:block">Edukasi gejala awal, deteksi tanda bahaya & konsultasi</p>
                    </div>
                </div>
            </div>

            @auth
                <div class="flex items-center gap-2.5">
                    <span class="hidden rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700 sm:inline">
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

                        {{-- Banner Darurat untuk HIGH --}}
                        @if ($urgencyLevel === 'HIGH')
                            <div class="mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs leading-relaxed text-red-800">
                                <strong>Perhatian Tanda Bahaya:</strong> Gejala yang terdeteksi berisiko tinggi. Segera menuju IGD atau fasilitas kesehatan terdekat, jangan hanya menunggu balasan pesan.
                            </div>
                        @endif

                        {{-- Quick Prompts (Pasien) --}}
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

                        {{-- Area Percakapan --}}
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

                        {{-- Input Pasien --}}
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

                        {{-- Form Balasan Konsultan --}}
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

                        <div class="mt-3 space-y-2">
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
        @endguest
    </main>
</div>
