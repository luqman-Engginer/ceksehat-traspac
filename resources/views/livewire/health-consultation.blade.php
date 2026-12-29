<div
    class="min-h-screen text-slate-900 antialiased"
    style="background: radial-gradient(circle at 80% 0%, #eef4f9 0%, #dce8f2 52%, #cfdce8 100%);"
    x-data="{
        toast: '',
        showFaskesModal: false,
        showToast(msg) {
            this.toast = msg;
            setTimeout(() => { this.toast = ''; }, 2400);
        },
        copyText(text, label = 'Tersalin') {
            navigator.clipboard.writeText(text);
            this.showToast(label);
        },
        consumePrefill() {
            const draft = sessionStorage.getItem('ceksehat_prefill_symptom');
            if (!draft) return;
            sessionStorage.removeItem('ceksehat_prefill_symptom');
            $wire.set('symptom', draft);
            this.showToast('Keluhan dari simulasi dimuat');
        }
    }"
    x-init="consumePrefill()"
    x-on:keydown.escape.window="showFaskesModal = false"
>
    <style>
        .print-only-card { display: none; }
        @media print {
            body { background: #fff !important; }
            header, aside, .no-print { display: none !important; }
            .print-card { box-shadow: none !important; border: 1px solid #cbd5e1 !important; background: #fff !important; }
            .print-only-card { display: block !important; }
        }
    </style>

    {{-- Toast Feedback --}}
    <div
        x-show="toast !== ''"
        x-transition
        class="no-print fixed bottom-5 right-5 z-50 rounded-2xl border border-[#5f8fae] bg-slate-900 px-4 py-2.5 text-xs font-semibold text-white shadow-lg"
        x-text="toast"
        style="display: none;"
    ></div>

    {{-- Top Bar Ringkas --}}
    <header class="sticky top-0 z-20 border-b border-[#b9cddc]/80 bg-[#f6f9fc]/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a
                    href="{{ route('landing') }}"
                    class="inline-flex items-center gap-1 rounded-full border border-[#b9cddc] bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-[#5f8fae] hover:text-[#3b6988]"
                >
                    ← Beranda
                </a>
                <div class="flex items-center gap-2.5">
                    <span class="hidden h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#5f8fae] text-white shadow-sm sm:flex">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 21s-6.5-4.35-9-8.5C1.2 9.4 3.1 5.5 7 5.5c2.1 0 3.7 1.1 5 2.7 1.3-1.6 2.9-2.7 5-2.7 3.9 0 5.8 3.9 4 7-2.5 4.15-9 8.5-9 8.5Z" opacity="0.22" fill="currentColor" stroke="none"/>
                            <path d="M3.5 12.5h4l2-4.5 3 8.5 2-4h5"/>
                        </svg>
                    </span>
                    <div>
                        <h1 class="text-sm font-extrabold leading-tight tracking-tight text-slate-900 sm:text-base">CekSehat Triage</h1>
                        <p class="hidden text-[11px] text-slate-500 sm:block">Triase cepat, kartu siap bawa IGD, log vital & eskalasi konsultan</p>
                    </div>
                </div>
            </div>

            @if (auth()->check())
                <div class="flex items-center gap-2">
                    <span class="hidden rounded-full border border-[#b9cddc] bg-white px-3 py-1 text-xs font-semibold text-[#3b6988] md:inline">
                        {{ $isConsultant ? 'Konsultan' : 'Pasien' }} • {{ auth()->user()->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="rounded-full border border-[#b9cddc] bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-[#eef4f9]"
                        >
                            Keluar
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-6 sm:px-6">
        @if (session('profile_status'))
            <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">
                {{ session('profile_status') }}
            </div>
        @endif
        @if (session('profile_error'))
            <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700">
                {{ session('profile_error') }}
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-12" x-data="{ navOpen: false }">
            {{-- Tombol Sidebar Mobile --}}
            <div class="no-print flex items-center justify-between lg:hidden">
                <button
                    type="button"
                    @click="navOpen = !navOpen"
                    class="inline-flex items-center gap-2 rounded-2xl border border-[#b9cddc] bg-white px-4 py-2.5 text-xs font-bold text-slate-800 shadow-sm"
                >
                    <span>☰ Menu Navigasi</span>
                </button>
                <span class="rounded-full border border-[#b9cddc] bg-white/90 px-3 py-1 text-[11px] font-semibold text-[#3b6988]">
                    {{ match($workspaceMode) { 'catalog' => 'Panduan Mandiri', 'medications' => 'Panduan Obat', 'account' => 'Profil & Pengaturan', default => 'Konsultasi Agent AI' } }}
                </span>
            </div>

            {{-- Sidebar Kiri --}}
            <aside class="no-print lg:col-span-3" :class="navOpen ? 'block' : 'hidden lg:block'">
                <div class="sticky top-20 space-y-3 rounded-[1.75rem] border border-[#b9cddc] bg-[#f4f8fb]/95 p-4 shadow-lg shadow-slate-900/5 backdrop-blur">
                    <div class="rounded-2xl bg-[#5f8fae] px-4 py-3.5 text-white">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-100/80">Workspace</div>
                        <div class="mt-0.5 text-sm font-extrabold">{{ $isConsultant ? 'Konsultan Triase' : 'Pasien Triase' }}</div>
                        <div class="mt-2 flex items-center justify-between text-[11px] text-slate-100/90">
                            <span>{{ $userSessionCount }} Sesi</span>
                            <span>Aktif</span>
                        </div>
                    </div>

                    <nav class="space-y-1.5 text-xs font-semibold">
                        <button type="button" wire:click="setWorkspaceMode('agent')" @click="navOpen = false" class="flex w-full items-center justify-between rounded-2xl px-3.5 py-2.5 text-left transition {{ $workspaceMode === 'agent' ? 'bg-[#5f8fae] text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                            <span>Konsultasi Agent AI</span>
                            <span class="rounded-full px-2 py-0.5 text-[10px] {{ $workspaceMode === 'agent' ? 'bg-white/20 text-white' : 'bg-[#dce8f2] text-[#3b6988]' }}">{{ $consultations->count() }}</span>
                        </button>

                        <button type="button" wire:click="setWorkspaceMode('catalog')" @click="navOpen = false" class="flex w-full items-center justify-between rounded-2xl px-3.5 py-2.5 text-left transition {{ $workspaceMode === 'catalog' ? 'bg-[#5f8fae] text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                            <span>Panduan Mandiri</span>
                            <span class="rounded-full px-2 py-0.5 text-[10px] {{ $workspaceMode === 'catalog' ? 'bg-white/20 text-white' : 'bg-[#dce8f2] text-[#3b6988]' }}">{{ count($conditions) }}</span>
                        </button>

                        <button type="button" wire:click="setWorkspaceMode('medications')" @click="navOpen = false" class="flex w-full items-center justify-between rounded-2xl px-3.5 py-2.5 text-left transition {{ $workspaceMode === 'medications' ? 'bg-[#5f8fae] text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                            <span>Panduan Obat</span>
                            <span class="rounded-full px-2 py-0.5 text-[10px] {{ $workspaceMode === 'medications' ? 'bg-white/20 text-white' : 'bg-[#dce8f2] text-[#3b6988]' }}">{{ count($medications) }}</span>
                        </button>
                    </nav>

                    {{-- Kontak Darurat Cepat --}}
                    <div class="rounded-2xl border border-[#c7d8e5] bg-white p-3.5">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-[#3b6988]">Kontak Darurat Cepat</div>
                        <p class="mt-0.5 text-[11px] text-slate-500">Salin nomor jika butuh bantuan segera.</p>
                        <div class="mt-2.5 space-y-1.5 text-xs">
                            <button type="button" @click="copyText('119', 'Nomor 119 disalin')" class="flex w-full items-center justify-between rounded-xl border border-red-200 bg-red-50 px-3 py-1.5 font-bold text-red-800 hover:bg-red-100">
                                <span>Ambulans / PSC</span>
                                <span>119</span>
                            </button>
                            <button type="button" @click="copyText('112', 'Nomor 112 disalin')" class="flex w-full items-center justify-between rounded-xl border border-[#c7d8e5] bg-[#f4f8fb] px-3 py-1.5 font-semibold text-slate-700 hover:bg-[#eef4f9]">
                                <span>Darurat Terpadu</span>
                                <span>112</span>
                            </button>
                        </div>
                    </div>

                    <div class="border-t border-[#c7d8e5] pt-3">
                        <button type="button" wire:click="setWorkspaceMode('account')" @click="navOpen = false" class="flex w-full items-center justify-between rounded-2xl px-3.5 py-2.5 text-left text-xs font-semibold transition {{ $workspaceMode === 'account' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                            <span>Profil & Pengaturan</span>
                            <span class="text-[10px] opacity-75">Akun</span>
                        </button>
                    </div>
                </div>
            </aside>

            {{-- Konten Utama --}}
            <div class="space-y-4 lg:col-span-9">
                {{-- Sub-tab Kontekstual --}}
                <div class="no-print flex flex-wrap items-center justify-between gap-2">
                    @if ($workspaceMode === 'agent')
                        <div class="inline-flex rounded-full border border-[#b9cddc] bg-white/90 p-1 text-xs font-semibold shadow-sm">
                            <button type="button" wire:click="setAgentTab('chat')" class="rounded-full px-3.5 py-1.5 transition {{ $agentTab === 'chat' ? 'bg-[#5f8fae] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">Chat & Triase</button>
                            <button type="button" wire:click="setAgentTab('queue')" class="rounded-full px-3.5 py-1.5 transition {{ $agentTab === 'queue' ? 'bg-[#5f8fae] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">{{ $isConsultant ? 'Antrean' : 'Riwayat' }} ({{ $consultations->count() }})</button>
                            <button type="button" wire:click="setAgentTab('guides')" class="rounded-full px-3.5 py-1.5 transition {{ $agentTab === 'guides' ? 'bg-[#5f8fae] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">Panduan Cepat</button>
                        </div>
                    @elseif ($workspaceMode === 'catalog')
                        <div class="inline-flex rounded-full border border-[#b9cddc] bg-white/90 p-1 text-xs font-semibold shadow-sm">
                            <button type="button" wire:click="setCatalogTab('conditions')" class="rounded-full px-3.5 py-1.5 transition {{ $catalogTab === 'conditions' ? 'bg-[#5f8fae] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">Katalog Kondisi</button>
                            <button type="button" wire:click="setCatalogTab('kit')" class="rounded-full px-3.5 py-1.5 transition {{ $catalogTab === 'kit' ? 'bg-[#5f8fae] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">Kit Darurat</button>
                        </div>
                    @elseif ($workspaceMode === 'account')
                        <div class="inline-flex rounded-full border border-[#b9cddc] bg-white/90 p-1 text-xs font-semibold shadow-sm">
                            <button type="button" wire:click="setAccountTab('profile')" class="rounded-full px-3.5 py-1.5 transition {{ $accountTab === 'profile' ? 'bg-[#5f8fae] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">Profil User</button>
                            <button type="button" wire:click="setAccountTab('settings')" class="rounded-full px-3.5 py-1.5 transition {{ $accountTab === 'settings' ? 'bg-[#5f8fae] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">Pengaturan</button>
                        </div>
                    @endif
                </div>

                @if ($workspaceMode === 'account')
                    <section class="rounded-[2rem] border border-[#c7d8e5] bg-white/95 p-5 shadow-xl shadow-slate-900/5 backdrop-blur sm:p-7">
                        @if ($profileStatus !== '') <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">{{ $profileStatus }}</div> @endif
                        @if ($profileError !== '') <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700">{{ $profileError }}</div> @endif

                        @if ($accountTab === 'profile')
                            <div class="grid gap-6 lg:grid-cols-12">
                                <div class="rounded-2xl border border-[#c7d8e5] bg-[#eef4f9] p-5 lg:col-span-5">
                                    <div class="flex items-center gap-3.5">
                                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#5f8fae] text-base font-extrabold text-white shadow-sm">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}</span>
                                        <div>
                                            <div class="text-sm font-extrabold text-slate-900">{{ auth()->user()->name }}</div>
                                            <div class="text-xs text-slate-500">{{ auth()->user()->email }}</div>
                                        </div>
                                    </div>
                                    <div class="mt-5 grid grid-cols-2 gap-2.5 text-xs">
                                        <div class="rounded-xl border border-[#c7d8e5] bg-white p-3"><div class="text-[10px] font-semibold uppercase text-slate-400">Peran</div><div class="mt-0.5 font-bold text-[#3b6988]">{{ $isConsultant ? 'Konsultan' : 'Pasien' }}</div></div>
                                        <div class="rounded-xl border border-[#c7d8e5] bg-white p-3"><div class="text-[10px] font-semibold uppercase text-slate-400">Status Akun</div><div class="mt-0.5 font-bold text-emerald-700">Aktif</div></div>
                                    </div>
                                </div>
                                <form wire:submit="saveProfile" class="space-y-4 lg:col-span-7">
                                    <div><h2 class="text-base font-extrabold text-slate-900">Informasi Profil</h2><p class="text-xs text-slate-500">Perubahan nama langsung tampil di header & catatan sesi.</p></div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700">Nama Lengkap</label>
                                        <input type="text" wire:model="profileName" class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-white px-4 py-2.5 text-sm focus:border-[#5f8fae] focus:outline-none">
                                        @error('profileName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700">Email Aktif</label>
                                        <input type="email" value="{{ auth()->user()->email }}" disabled class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-slate-100 px-4 py-2.5 text-sm text-slate-500">
                                    </div>
                                    <button type="submit" class="rounded-full bg-slate-900 px-6 py-2.5 text-xs font-bold text-white transition hover:bg-[#5f8fae]">Simpan Profil</button>
                                </form>
                            </div>
                        @else
                            <div class="grid gap-6 lg:grid-cols-12">
                                <form wire:submit="savePreferences" class="space-y-4 rounded-2xl border border-[#c7d8e5] bg-white p-5 lg:col-span-6">
                                    <h2 class="text-base font-extrabold text-slate-900">Preferensi Konsultasi</h2>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700">Mode Default Saat Masuk</label>
                                        <select wire:model="prefDefaultMode" class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-white px-4 py-2.5 text-sm focus:border-[#5f8fae] focus:outline-none">
                                            <option value="agent">Konsultasi Agent AI</option>
                                            <option value="catalog">Panduan Mandiri</option>
                                            <option value="medications">Panduan Obat</option>
                                        </select>
                                    </div>
                                    <label class="flex cursor-pointer items-center justify-between rounded-2xl border border-[#c7d8e5] bg-[#f4f8fb] px-4 py-3 text-xs">
                                        <span class="font-semibold text-slate-700">Tampilkan banner peringatan Red Flag HIGH</span>
                                        <input type="checkbox" wire:model="prefRedFlagBanner" class="h-4 w-4 rounded border-slate-300 text-[#5f8fae]">
                                    </label>
                                    <label class="flex cursor-pointer items-center justify-between rounded-2xl border border-[#c7d8e5] bg-[#f4f8fb] px-4 py-3 text-xs">
                                        <span class="font-semibold text-slate-700">Sertakan timestamp saat Salin Ringkasan</span>
                                        <input type="checkbox" wire:model="prefIncludeTimestamps" class="h-4 w-4 rounded border-slate-300 text-[#5f8fae]">
                                    </label>
                                    <button type="submit" class="rounded-full bg-[#5f8fae] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#4a7896]">Simpan Pengaturan</button>
                                </form>

                                <form wire:submit="updatePassword" class="space-y-4 rounded-2xl border border-[#c7d8e5] bg-white p-5 lg:col-span-6">
                                    <h2 class="text-base font-extrabold text-slate-900">Ganti Password</h2>
                                    @if ($passwordStatus !== '') <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-xs font-semibold text-emerald-800">{{ $passwordStatus }}</div> @endif
                                    @if ($passwordError !== '') <div class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-2 text-xs font-semibold text-red-700">{{ $passwordError }}</div> @endif
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700">Password Saat Ini</label>
                                        <input type="password" wire:model="currentPassword" class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-white px-4 py-2.5 text-sm focus:border-[#5f8fae] focus:outline-none">
                                        @error('currentPassword') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="grid gap-3 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700">Password Baru</label>
                                            <input type="password" wire:model="newPassword" class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-white px-4 py-2.5 text-sm focus:border-[#5f8fae] focus:outline-none">
                                            @error('newPassword') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700">Konfirmasi</label>
                                            <input type="password" wire:model="newPassword_confirmation" class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-white px-4 py-2.5 text-sm focus:border-[#5f8fae] focus:outline-none">
                                        </div>
                                    </div>
                                    <button type="submit" class="rounded-full bg-slate-900 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#5f8fae]">Perbarui Password</button>
                                </form>
                            </div>
                        @endif
                    </section>
                @elseif ($workspaceMode === 'medications')
                    <section class="rounded-[2rem] border border-[#c7d8e5] bg-white/95 p-5 shadow-xl shadow-slate-900/5 backdrop-blur sm:p-7">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-lg font-extrabold text-slate-900">Panduan Obat (Edukasi, Bukan Resep)</h2>
                                <p class="text-xs text-slate-500">Cek fungsi, jeda aman & peringatan sebelum bertanya ke apoteker/dokter.</p>
                            </div>
                            <input type="text" wire:model.live.debounce.200ms="medSearch" class="w-full rounded-full border border-[#b9cddc] bg-white px-4 py-2 text-xs focus:border-[#5f8fae] focus:outline-none sm:w-64" placeholder="Cari paracetamol, oralit, salin...">
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">
                            @forelse ($medications as $med)
                                <button type="button" wire:click="selectMedication('{{ $med['slug'] }}')" class="flex flex-col items-start rounded-2xl border px-3.5 py-2.5 text-left transition {{ $activeMed['slug'] === $med['slug'] ? 'border-[#5f8fae] bg-[#eef4f9] text-[#2e5874] shadow-sm' : 'border-[#c7d8e5] bg-white text-slate-700 hover:bg-[#f4f8fb]' }}">
                                    <span class="w-full truncate text-xs font-bold">{{ $med['name'] }}</span>
                                    <span class="mt-0.5 w-full truncate text-[10px] opacity-75">{{ $med['group'] }}</span>
                                </button>
                            @empty
                                <p class="col-span-full py-4 text-xs text-slate-500">Tidak ada obat yang cocok.</p>
                            @endforelse
                        </div>

                        @if (! empty($activeMed))
                            <div class="mt-6 space-y-4 border-t border-slate-100 pt-5">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between sm:gap-4">
                                    <div class="min-w-0 flex-1">
                                        <h3 class="text-base font-extrabold text-slate-900">{{ $activeMed['name'] }}</h3>
                                        <p class="text-xs font-semibold text-[#4a7896]">{{ $activeMed['group'] }}</p>
                                    </div>
                                    @if (! $isConsultant)
                                        <button type="button" wire:click="consultConditionWithAgent('penggunaan {{ $activeMed['name'] }}')" class="shrink-0 whitespace-nowrap rounded-full bg-slate-900 px-4 py-1.5 text-xs font-semibold text-white hover:bg-[#5f8fae]">Tanya Agent AI</button>
                                    @endif
                                </div>

                                <div class="grid items-stretch gap-3 sm:grid-cols-2">
                                    <div class="h-full rounded-2xl border border-[#c7d8e5] bg-white p-4">
                                        <h4 class="text-xs font-bold uppercase text-slate-500">Kegunaan Umum</h4>
                                        <p class="mt-1.5 text-xs leading-relaxed text-slate-700">{{ $activeMed['uses'] }}</p>
                                    </div>
                                    <div class="h-full rounded-2xl border border-[#c7d8e5] bg-white p-4">
                                        <h4 class="text-xs font-bold uppercase text-slate-500">Aturan Pakai Aman</h4>
                                        <p class="mt-1.5 text-xs leading-relaxed text-slate-700">{{ $activeMed['safe_guidance'] }}</p>
                                    </div>
                                </div>

                                {{-- Cek Cepat Sebelum Minum --}}
                                <div
                                    class="rounded-2xl border border-[#c7d8e5] bg-[#f4f8fb] p-4"
                                    x-data="{
                                        checks: { label: false, allergy: false, duplicate: false },
                                        reset() { this.checks = { label: false, allergy: false, duplicate: false }; },
                                        get readyCount() { return Object.values(this.checks).filter(Boolean).length; },
                                        get statusText() {
                                            if (this.readyCount === 3) return '3/3 terpenuhi — tetap ikuti label & tanya apoteker jika ragu';
                                            return this.readyCount + '/3 poin — centang manual sebelum minum obat';
                                        }
                                    }"
                                >
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <h4 class="text-xs font-bold uppercase text-[#3b6988]">Cek Cepat Sebelum Minum</h4>
                                            <p class="text-[11px] text-slate-500">
                                                Pengingat mandiri di browser (tidak tersimpan ke server):
                                                <span class="font-semibold text-slate-700" x-text="statusText"></span>
                                            </p>
                                        </div>
                                        <button
                                            type="button"
                                            @click="reset(); showToast('Cek obat direset')"
                                            class="rounded-full border border-[#b9cddc] bg-white px-3 py-1 text-[11px] font-semibold text-slate-600 hover:bg-[#eef4f9]"
                                        >
                                            Reset
                                        </button>
                                    </div>
                                    <div class="mt-3 grid gap-2 sm:grid-cols-3">
                                        <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#c7d8e5] bg-white px-3 py-2 text-xs text-slate-700">
                                            <input type="checkbox" x-model="checks.label" class="h-4 w-4 rounded border-slate-300 text-[#5f8fae]">
                                            <span>Kemasan & dosis sesuai</span>
                                        </label>
                                        <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#c7d8e5] bg-white px-3 py-2 text-xs text-slate-700">
                                            <input type="checkbox" x-model="checks.allergy" class="h-4 w-4 rounded border-slate-300 text-[#5f8fae]">
                                            <span>Tidak ada riwayat alergi</span>
                                        </label>
                                        <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#c7d8e5] bg-white px-3 py-2 text-xs text-slate-700">
                                            <input type="checkbox" x-model="checks.duplicate" class="h-4 w-4 rounded border-slate-300 text-[#5f8fae]">
                                            <span>Tidak dobel zat aktif</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="grid items-stretch gap-3 sm:grid-cols-2">
                                    <div class="h-full rounded-2xl border border-amber-200 bg-amber-50/70 p-4">
                                        <h4 class="text-xs font-bold text-amber-900">Peringatan & Interaksi</h4>
                                        <ul class="mt-2 space-y-1 text-xs text-amber-900">
                                            @foreach ($activeMed['warnings'] as $w)
                                                <li>• {{ $w }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="h-full rounded-2xl border border-red-200 bg-red-50 p-4">
                                        <h4 class="text-xs font-bold text-red-800">Kapan Wajib ke Dokter / Apoteker</h4>
                                        <p class="mt-2 text-xs leading-relaxed text-red-700">{{ $activeMed['when_consult'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </section>
                @elseif ($workspaceMode === 'agent')
                    @if ($agentTab === 'chat')
                        <section class="print-card rounded-[2rem] border border-[#c7d8e5] bg-white/95 p-5 shadow-xl shadow-slate-900/5 backdrop-blur sm:p-7">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    @php
                                        $badgeClass = match ($urgencyLevel) {
                                            'HIGH' => 'bg-red-50 text-red-700 border-red-200',
                                            'MEDIUM' => 'bg-amber-50 text-amber-800 border-amber-200',
                                            default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        };
                                    @endphp
                                    <span class="rounded-full border px-3 py-1 text-xs font-semibold {{ $badgeClass }}">{{ $urgencyLevel }} — {{ $urgencyLabel }}</span>
                                    <span class="rounded-full bg-[#eef4f9] px-2.5 py-1 text-[11px] font-medium text-[#3b6988]">{{ $status }}</span>
                                </div>

                                <div class="no-print flex flex-wrap items-center gap-2">
                                    @if ($summaryText !== '')
                                        <button type="button" @click="showFaskesModal = true" class="rounded-full border border-[#5f8fae] bg-[#5f8fae] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#4a7896]">Preview & Cetak Kartu</button>
                                        <button type="button" onclick="window.print()" class="rounded-full border border-[#b9cddc] bg-[#eef4f9] px-3.5 py-1.5 text-xs font-semibold text-[#3b6988] hover:bg-[#dce8f2]">Cetak / PDF</button>
                                        <button type="button" x-data="{ copied: false }" x-on:click="copyText(@js($summaryText), 'Kartu ringkasan disalin'); copied = true; setTimeout(() => copied = false, 2000)" class="rounded-full border border-[#b9cddc] bg-white px-3.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-[#f4f8fb]"><span x-show="!copied">Salin Kartu Faskes</span><span x-show="copied" class="text-emerald-700">Tersalin</span></button>
                                    @endif
                                    @if (! $isConsultant)
                                        <button type="button" wire:click="newSession" class="rounded-full border border-[#b9cddc] bg-white px-3.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-[#f4f8fb]">Sesi Baru</button>
                                    @endif
                                    @if ($consultationId && $status !== 'RESOLVED' && ! $isConsultant)
                                        <button type="button" wire:click="escalateConsultation" class="rounded-full bg-[#5f8fae] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#4a7896]">Eskalasi ke Konsultan</button>
                                    @endif
                                </div>
                            </div>

                            {{-- Kartu Khusus Cetak / PDF (muncul saat window.print()) --}}
                            @if ($consultationId && $messages->isNotEmpty())
                                <div class="print-only-card mt-4 overflow-hidden rounded-2xl border border-[#b9cddc] bg-white">
                                    <div class="bg-[#5f8fae] px-5 py-3 text-sm font-extrabold tracking-wide text-white">
                                        KARTU SIAP BAWA FASKES — CEKSEHAT
                                    </div>
                                    <div class="space-y-2 p-5 text-xs text-slate-800">
                                        <div><strong>Pasien:</strong> {{ auth()->user()->name ?? '-' }}</div>
                                        <div><strong>Keluhan Utama:</strong> {{ $handoverCard['chief_complaint'] }}</div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <strong>Urgensi & Status:</strong>
                                            <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $badgeClass }}">{{ $urgencyLevel }}</span>
                                            <span>({{ $urgencyLabel }}) | {{ $status }}</span>
                                        </div>
                                        <div><strong>Vital Terakhir:</strong> Suhu {{ $handoverCard['latest_temp'] }} | Nyeri {{ $handoverCard['latest_pain'] }} | Tren: {{ $handoverCard['trend_label'] }}</div>
                                        <div class="mt-3 space-y-1.5 border-t border-slate-200 pt-3 font-mono text-[11px]">
                                            @foreach ($messages as $m)
                                                @php $ts = ($prefIncludeTimestamps && ! empty($m->created_at)) ? "[{$m->created_at}] " : ''; @endphp
                                                <div>{{ $ts }}[{{ strtoupper($m->sender_role) }}] {{ $m->content }}</div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($urgencyLevel === 'HIGH' && $prefRedFlagBanner)
                                <div class="no-print mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs leading-relaxed text-red-800">
                                    <strong>Perhatian Tanda Bahaya:</strong> Segera menuju IGD atau hubungi 119, jangan hanya menunggu balasan pesan.
                                </div>
                            @endif

                            {{-- Kartu Ringkasan Siap Bawa ke Faskes / IGD --}}
                            @if ($consultationId && $messages->isNotEmpty())
                                <div class="no-print mt-4 grid gap-2 rounded-2xl border border-[#c7d8e5] bg-[#f4f8fb] p-3.5 text-xs sm:grid-cols-4">
                                    <div class="sm:col-span-2">
                                        <div class="text-[10px] font-bold uppercase text-slate-400">Keluhan Utama (Siap Bawa)</div>
                                        <div class="mt-0.5 truncate font-semibold text-slate-800">{{ $handoverCard['chief_complaint'] }}</div>
                                    </div>
                                    <div>
                                        <div class="text-[10px] font-bold uppercase text-slate-400">Vital Terakhir</div>
                                        <div class="mt-0.5 font-semibold text-slate-800">{{ $handoverCard['latest_temp'] }} • Nyeri {{ $handoverCard['latest_pain'] }}</div>
                                    </div>
                                    <div>
                                        <div class="text-[10px] font-bold uppercase text-slate-400">Tren Gejala</div>
                                        <div class="mt-0.5 font-bold text-[#3b6988]">{{ $handoverCard['trend_label'] }}</div>
                                    </div>
                                </div>
                            @endif

                            @if (! $isConsultant)
                                <div class="no-print mt-4 flex flex-wrap items-center gap-2">
                                    <span class="text-[11px] font-medium text-slate-500">Contoh cepat:</span>
                                    <button type="button" wire:click="setQuickSymptom('Demam ringan dan badan lemas sejak pagi')" class="rounded-full border border-[#c7d8e5] bg-[#f4f8fb] px-3 py-1 text-xs text-slate-700 hover:border-[#5f8fae]">Demam ringan</button>
                                    <button type="button" wire:click="setQuickSymptom('Pusing dan sedikit mual setelah kurang tidur')" class="rounded-full border border-[#c7d8e5] bg-[#f4f8fb] px-3 py-1 text-xs text-slate-700 hover:border-[#5f8fae]">Pusing & mual</button>
                                    <button type="button" wire:click="setQuickSymptom('Sesak napas dan nyeri dada mendadak')" class="rounded-full border border-red-200 bg-red-50 px-3 py-1 text-xs text-red-700 hover:bg-red-100">Uji Red Flag</button>
                                </div>
                            @endif

                            <div
                                x-data="{ count: {{ $messages->count() }} }"
                                x-init="$el.scrollTop = $el.scrollHeight"
                                x-effect="if ({{ $messages->count() }} !== count) { count = {{ $messages->count() }}; $nextTick(() => { $el.scrollTop = $el.scrollHeight; }); }"
                                class="no-print mt-4 h-[410px] space-y-3 overflow-y-auto rounded-2xl border border-[#c7d8e5] bg-[#f4f8fb]/85 p-4 sm:p-5"
                            >
                                @forelse ($messages as $msg)
                                    @php
                                        $bubbleStyle = match ($msg->sender_role) {
                                            'user' => 'ml-auto max-w-[82%] bg-[#5f8fae] text-white rounded-2xl rounded-tr-sm',
                                            'consultant' => 'mr-auto max-w-[88%] border border-[#b9cddc] bg-[#eef4f9] text-slate-900 rounded-2xl rounded-tl-sm',
                                            default => 'mr-auto max-w-[88%] border border-[#c7d8e5] bg-white text-slate-800 rounded-2xl rounded-tl-sm',
                                        };
                                    @endphp
                                    <div class="px-4 py-3 text-sm shadow-sm {{ $bubbleStyle }}">
                                        <div class="mb-1 flex items-center justify-between gap-4 text-[10px] font-semibold uppercase tracking-wide opacity-75">
                                            <span>{{ $msg->sender_role === 'user' ? 'Pasien' : ($msg->sender_role === 'consultant' ? 'Konsultan' : 'CekSehat AI') }}</span>
                                            @if ($msg->urgency_tag) <span>{{ $msg->urgency_tag }}</span> @endif
                                        </div>
                                        <div class="whitespace-pre-line leading-relaxed">{{ $msg->content }}</div>
                                    </div>
                                @empty
                                    <div class="flex h-full flex-col items-center justify-center text-center">
                                        <p class="text-sm font-semibold text-slate-700">{{ $isConsultant ? 'Pilih sesi dari tab Antrean' : 'Ceritakan keluhan awal yang dirasakan' }}</p>
                                        <p class="mt-1 max-w-md text-xs text-slate-500">{{ $isConsultant ? 'Sesi berstatus ESCALATED menunggu balasan Anda.' : 'Sistem menilai urgensi, menyusun langkah awal, dan menyiapkan kartu ringkasan faskes.' }}</p>
                                    </div>
                                @endforelse
                                <div wire:loading wire:target="sendSymptom" class="mr-auto max-w-[70%] rounded-2xl border border-[#c7d8e5] bg-white px-4 py-3 text-xs text-slate-500">Menganalisis gejala dan menyusun panduan preventif...</div>
                            </div>

                            @if ($consultationId)
                                <div class="no-print mt-4 rounded-2xl border border-[#c7d8e5] bg-[#f4f8fb] p-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-extrabold text-slate-800">Log Pemantauan Gejala ({{ count($vitalLogs) }})</span>
                                            <span class="rounded-full border border-[#b9cddc] bg-white px-2.5 py-0.5 text-[10px] font-bold text-[#3b6988]">Tren: {{ $vitalTrend['label'] }}</span>
                                        </div>
                                        @if ($vitalStatus !== '') <span class="text-[11px] font-semibold text-[#3b6988]">{{ $vitalStatus }}</span> @endif
                                    </div>
                                    <p class="mt-0.5 text-[11px] text-slate-500">Catat suhu & nyeri berkala agar tren kondisi terlihat jelas saat eskalasi.</p>
                                    @if (! empty($vitalLogs))
                                        <div class="mt-2.5 flex flex-wrap gap-2">
                                            @foreach ($vitalLogs as $v)
                                                <span class="rounded-full border border-[#c7d8e5] bg-white px-3 py-1 text-[11px] text-slate-700"><strong>{{ $v['time'] }}</strong> • Suhu {{ $v['temp'] }} • Nyeri {{ $v['pain'] }}{{ ($v['note'] ?? '') !== '' ? ' — ' . $v['note'] : '' }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                    @if (! $isConsultant)
                                        <form wire:submit="addVitalLog" class="no-print mt-3 grid gap-2 sm:grid-cols-12">
                                            <input type="number" step="0.1" wire:model="vitalTemp" placeholder="Suhu °C (37.5)" class="rounded-xl border border-[#b9cddc] bg-white px-3 py-2 text-xs sm:col-span-3">
                                            <input type="number" min="0" max="10" wire:model="vitalPain" placeholder="Nyeri 0–10" class="rounded-xl border border-[#b9cddc] bg-white px-3 py-2 text-xs sm:col-span-2">
                                            <input type="text" wire:model="vitalNote" placeholder="Catatan singkat (opsional)" class="rounded-xl border border-[#b9cddc] bg-white px-3 py-2 text-xs sm:col-span-5">
                                            <button type="submit" class="rounded-xl bg-[#5f8fae] px-3 py-2 text-xs font-semibold text-white hover:bg-[#4a7896] sm:col-span-2">+ Catat</button>
                                        </form>
                                    @endif
                                </div>
                            @endif

                            @if (! $isConsultant)
                                <form wire:submit="sendSymptom" class="no-print mt-4 flex gap-2">
                                    <input type="text" wire:model="symptom" class="flex-1 rounded-full border border-[#b9cddc] bg-white px-4 py-2.5 text-sm focus:border-[#5f8fae] focus:outline-none" placeholder="Contoh: demam 38C sejak malam, tenggorokan agak gatal...">
                                    <button type="submit" wire:loading.attr="disabled" class="rounded-full bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#5f8fae] disabled:opacity-60">
                                        <span wire:loading.remove wire:target="sendSymptom">Kirim</span><span wire:loading wire:target="sendSymptom">...</span>
                                    </button>
                                </form>
                                @error('symptom') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            @endif

                            @if ($isConsultant && $consultationId)
                                <form wire:submit="replyAsConsultant" x-data="{ c1: false, c2: false }" class="no-print mt-4 rounded-2xl border border-[#b9cddc] bg-[#eef4f9] p-4">
                                    <label class="block text-xs font-semibold text-[#2e5874]">Balasan Konsultan (Otomatis mengubah status menjadi RESOLVED)</label>
                                    <div class="mt-2 flex flex-wrap gap-3 text-[11px] text-slate-600">
                                        <label class="flex cursor-pointer items-center gap-1.5"><input type="checkbox" x-model="c1" class="rounded border-slate-300 text-[#5f8fae]"><span>Red flag / IGD sudah diperingatkan</span></label>
                                        <label class="flex cursor-pointer items-center gap-1.5"><input type="checkbox" x-model="c2" class="rounded border-slate-300 text-[#5f8fae]"><span>Langkah tindak lanjut tertulis jelas</span></label>
                                    </div>
                                    <div class="mt-2.5 flex gap-2">
                                        <input type="text" wire:model="consultantReply" class="flex-1 rounded-full border border-[#b9cddc] bg-white px-4 py-2 text-sm focus:border-[#5f8fae] focus:outline-none" placeholder="Tulis arahan lanjutan atau rekomendasi pemeriksaan...">
                                        <button type="submit" wire:loading.attr="disabled" class="rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#5f8fae] disabled:opacity-60">Kirim & Selesaikan</button>
                                    </div>
                                    @error('consultantReply') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </form>
                            @endif
                        </section>
                    @elseif ($agentTab === 'queue')
                        <section class="rounded-[2rem] border border-[#c7d8e5] bg-white/95 p-5 shadow-xl shadow-slate-900/5 backdrop-blur sm:p-7">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <h2 class="text-base font-extrabold text-slate-900">{{ $isConsultant ? 'Antrean Konsultasi' : 'Riwayat Konsultasi' }}</h2>
                                @if ($isConsultant)
                                    <div class="inline-flex rounded-full bg-[#eef4f9] p-1 text-[11px] font-semibold">
                                        <button type="button" wire:click="setQueueFilter('ALL')" class="rounded-full px-3 py-1 {{ $queueFilter === 'ALL' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600' }}">Semua ({{ $queueCounts['ALL'] }})</button>
                                        <button type="button" wire:click="setQueueFilter('ESCALATED')" class="rounded-full px-3 py-1 {{ $queueFilter === 'ESCALATED' ? 'bg-white text-amber-700 shadow-sm' : 'text-slate-600' }}">Antre ({{ $queueCounts['ESCALATED'] }})</button>
                                        <button type="button" wire:click="setQueueFilter('RESOLVED')" class="rounded-full px-3 py-1 {{ $queueFilter === 'RESOLVED' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600' }}">Selesai ({{ $queueCounts['RESOLVED'] }})</button>
                                    </div>
                                @endif
                            </div>
                            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                                @forelse ($consultations as $item)
                                    <button type="button" wire:click="openConsultation({{ $item->id }})" class="rounded-2xl border p-4 text-left transition {{ $consultationId === $item->id ? 'border-[#5f8fae] bg-[#eef4f9]' : 'border-[#c7d8e5] bg-white hover:bg-[#f4f8fb]' }}">
                                        <div class="truncate text-sm font-bold text-slate-900">{{ $item->title }}</div>
                                        <div class="mt-2 flex items-center justify-between text-xs text-slate-500">
                                            <span>{{ $item->urgency_level }}</span>
                                            <span class="font-semibold {{ $item->status === 'ESCALATED' ? 'text-amber-700' : ($item->status === 'RESOLVED' ? 'text-emerald-700' : 'text-slate-500') }}">{{ $item->status }}</span>
                                        </div>
                                    </button>
                                @empty
                                    <p class="col-span-2 py-8 text-center text-sm text-slate-500">{{ $isConsultant ? 'Tidak ada sesi di filter ini.' : 'Belum ada riwayat sesi.' }}</p>
                                @endforelse
                            </div>
                        </section>
                    @else
                        <section class="rounded-[2rem] border border-[#c7d8e5] bg-white/95 p-5 shadow-xl shadow-slate-900/5 backdrop-blur sm:p-7">
                            <h2 class="text-base font-extrabold text-slate-900">Panduan Pencegahan Cepat</h2>
                            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                @foreach ($guides as $guide)
                                    <div class="rounded-2xl border border-[#c7d8e5] bg-white p-4">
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
                        <section class="rounded-[2rem] border border-[#c7d8e5] bg-white/95 p-5 shadow-xl shadow-slate-900/5 backdrop-blur sm:p-7">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div><h2 class="text-lg font-extrabold text-slate-900">Panduan Mandiri & Cara Menghadapi Gejala</h2><p class="text-xs text-slate-500">{{ count($conditions) }} kondisi umum & dukungan rumah non-obat (untuk obat, buka Panduan Obat).</p></div>
                                <input type="text" wire:model.live.debounce.200ms="catalogSearch" class="w-full rounded-full border border-[#b9cddc] bg-white px-4 py-2 text-xs focus:border-[#5f8fae] focus:outline-none sm:w-56" placeholder="Cari migrain, gerd, diare...">
                            </div>
                            <div class="mt-4 flex flex-wrap items-center gap-1.5">
                                @foreach (['ALL' => 'Semua', 'LOW' => 'LOW', 'MEDIUM' => 'MEDIUM', 'HIGH' => 'HIGH'] as $lvl => $label)
                                    <button type="button" wire:click="setCatalogUrgencyFilter('{{ $lvl }}')" class="rounded-full border px-3 py-1 text-[11px] font-semibold transition {{ $catalogUrgencyFilter === $lvl ? 'border-[#5f8fae] bg-[#5f8fae] text-white' : 'border-[#c7d8e5] bg-white text-slate-600 hover:bg-[#f4f8fb]' }}">{{ $label }}</button>
                                @endforeach
                            </div>
                            <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">
                                @forelse ($conditions as $cond)
                                    @php
                                        $urgDot = match ($cond['urgency']) {
                                            'HIGH' => 'bg-red-500',
                                            'MEDIUM' => 'bg-amber-500',
                                            default => 'bg-emerald-500',
                                        };
                                    @endphp
                                    <button type="button" wire:click="selectCondition('{{ $cond['slug'] }}')" class="flex items-center gap-2 rounded-2xl border px-3.5 py-2.5 text-left text-xs font-semibold transition {{ $activeCondition['slug'] === $cond['slug'] ? 'border-[#5f8fae] bg-[#eef4f9] text-[#2e5874] shadow-sm' : 'border-[#c7d8e5] bg-white text-slate-700 hover:bg-[#f4f8fb]' }}">
                                        <span class="h-2 w-2 shrink-0 rounded-full {{ $urgDot }}"></span>
                                        <span class="truncate">{{ $cond['title'] }}</span>
                                    </button>
                                @empty
                                    <p class="col-span-full py-4 text-xs text-slate-500">Tidak ada kondisi yang cocok.</p>
                                @endforelse
                            </div>
                            @if (! empty($activeCondition))
                                <div class="mt-6 space-y-5 border-t border-slate-100 pt-5">
                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between sm:gap-4">
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h3 class="text-base font-bold text-slate-900">{{ $activeCondition['title'] }}</h3>
                                                <span class="rounded-full border border-[#b9cddc] bg-[#eef4f9] px-2.5 py-0.5 text-[10px] font-bold text-[#3b6988]">{{ $activeCondition['urgency'] }}</span>
                                            </div>
                                            <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $activeCondition['summary'] }}</p>
                                        </div>
                                        <div class="flex shrink-0 items-center gap-2">
                                            @if ($conditionSummaryText !== '')
                                                <button type="button" x-data="{ copied: false }" x-on:click="copyText(@js($conditionSummaryText), 'Panduan disalin'); copied = true; setTimeout(() => copied = false, 2000)" class="whitespace-nowrap rounded-full border border-[#b9cddc] bg-white px-3.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-[#f4f8fb]"><span x-show="!copied">Salin Panduan</span><span x-show="copied" class="text-emerald-700">Tersalin</span></button>
                                            @endif
                                            @if (! $isConsultant)
                                                <button type="button" wire:click="consultConditionWithAgent('{{ $activeCondition['title'] }}')" class="whitespace-nowrap rounded-full bg-slate-900 px-4 py-1.5 text-xs font-semibold text-white hover:bg-[#5f8fae]">Tanya Agent AI</button>
                                            @endif
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Cara Menghadapi Gejala (0–15 Menit)</h4>
                                        <ul class="mt-2 space-y-1.5 text-sm text-slate-700">
                                            @foreach ($activeCondition['first_steps'] as $step)
                                                <li class="flex items-start gap-2"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#5f8fae]"></span><span>{{ $step }}</span></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="grid items-stretch gap-3 sm:grid-cols-2">
                                        @foreach ($activeCondition['home_supports'] as $support)
                                            <div class="flex h-full flex-col justify-between rounded-2xl border border-[#c7d8e5] bg-white p-4">
                                                <div>
                                                    <div class="text-xs font-bold text-slate-900">{{ $support['name'] }}</div>
                                                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ $support['prep'] }}</p>
                                                </div>
                                                <p class="mt-2 text-[11px] font-medium text-amber-800">Catatan: {{ $support['caution'] }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="grid items-stretch gap-3 sm:grid-cols-2">
                                        <div class="h-full rounded-2xl border border-[#c7d8e5] bg-white p-4"><h4 class="text-xs font-bold text-slate-900">Yang Sebaiknya Dihindari</h4><ul class="mt-2 space-y-1 text-xs text-slate-600">@foreach ($activeCondition['avoid'] as $avoidItem)<li>• {{ $avoidItem }}</li>@endforeach</ul></div>
                                        <div class="h-full rounded-2xl border border-red-200 bg-red-50 p-4"><h4 class="text-xs font-bold text-red-800">Kapan Wajib ke IGD / Faskes</h4><p class="mt-2 text-xs leading-relaxed text-red-700">{{ $activeCondition['red_flags'] }}</p></div>
                                    </div>
                                </div>
                            @endif
                        </section>
                    @else
                        <section class="rounded-[2rem] border border-[#c7d8e5] bg-white/95 p-5 shadow-xl shadow-slate-900/5 backdrop-blur sm:p-7" x-data="{ total: {{ count($emergencyKit) }}, checked: JSON.parse(localStorage.getItem('ceksehat_kit_v1') || '{}'), toggle(id) { this.checked[id] = !this.checked[id]; localStorage.setItem('ceksehat_kit_v1', JSON.stringify(this.checked)); }, resetKit() { this.checked = {}; localStorage.removeItem('ceksehat_kit_v1'); }, get doneCount() { return Object.values(this.checked).filter(Boolean).length; }, get pct() { return this.total ? Math.round((this.doneCount / this.total) * 100) : 0; } }">
                            <div class="flex items-center justify-between gap-2">
                                <div><h2 class="text-base font-extrabold text-slate-900">Checklist Kit Darurat Mandiri</h2><p class="text-xs text-slate-500">Tersimpan otomatis di browser (<span x-text="doneCount"></span>/{{ count($emergencyKit) }})</p></div>
                                <button type="button" @click="resetKit(); showToast('Checklist direset')" class="rounded-full border border-[#b9cddc] bg-white px-3 py-1 text-xs font-medium text-slate-600 hover:bg-[#f4f8fb]">Reset</button>
                            </div>
                            <div class="mt-4 h-2.5 w-full overflow-hidden rounded-full bg-[#e8f0f6]"><div class="h-full rounded-full bg-[#5f8fae] transition-all duration-300" :style="`width: ${pct}%`"></div></div>
                            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                                @foreach ($emergencyKit as $kit)
                                    <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-[#c7d8e5] bg-white p-4 transition hover:bg-[#f4f8fb]">
                                        <input type="checkbox" :checked="!!checked['{{ $kit['id'] }}']" @change="toggle('{{ $kit['id'] }}')" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#5f8fae]">
                                        <div><div class="text-xs font-bold text-slate-900" :class="checked['{{ $kit['id'] }}'] ? 'line-through opacity-60' : ''">{{ $kit['label'] }}</div><div class="mt-0.5 text-[11px] text-slate-500">{{ $kit['note'] }}</div></div>
                                    </label>
                                @endforeach
                            </div>
                        </section>
                    @endif
                @endif
            </div>
        </div>
    </main>

    {{-- Modal Preview & Cetak Kartu Siap Bawa Faskes --}}
    @if ($consultationId && $messages->isNotEmpty())
        @php
            $modalBadgeClass = match ($urgencyLevel) {
                'HIGH' => 'bg-red-50 text-red-700 border-red-200',
                'MEDIUM' => 'bg-amber-50 text-amber-800 border-amber-200',
                default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            };
        @endphp
        <div
            x-show="showFaskesModal"
            x-transition
            style="display: none;"
            class="no-print fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs"
        >
            <div class="w-full max-w-2xl overflow-hidden rounded-3xl border border-[#c7d8e5] bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-100 bg-[#f4f8fb] px-5 py-3.5">
                    <div class="text-sm font-extrabold text-slate-900">Kartu Siap Bawa Faskes</div>
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            onclick="printFaskesCard()"
                            class="rounded-full bg-slate-900 px-4 py-1.5 text-xs font-semibold text-white hover:bg-[#5f8fae]"
                        >
                            Cetak Kartu
                        </button>
                        <button
                            type="button"
                            @click="showFaskesModal = false"
                            class="rounded-full border border-[#b9cddc] bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100"
                        >
                            Tutup
                        </button>
                    </div>
                </div>

                <div id="faskes-card-print" class="max-h-[75vh] overflow-y-auto p-5">
                    <div class="card overflow-hidden rounded-2xl border border-[#b9cddc] bg-white">
                        <div class="head bg-[#5f8fae] px-5 py-3 text-sm font-extrabold tracking-wide text-white">
                            KARTU SIAP BAWA FASKES — CEKSEHAT
                        </div>
                        <div class="body space-y-2.5 p-5 text-xs text-slate-800">
                            <div class="row"><strong>Pasien:</strong> {{ auth()->user()->name ?? '-' }}</div>
                            <div class="row"><strong>Keluhan Utama:</strong> {{ $handoverCard['chief_complaint'] }}</div>
                            <div class="row flex flex-wrap items-center gap-2">
                                <strong>Urgensi & Status:</strong>
                                <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $modalBadgeClass }}">{{ $urgencyLevel }}</span>
                                <span>({{ $urgencyLabel }}) | {{ $status }}</span>
                            </div>
                            <div class="row"><strong>Vital Terakhir:</strong> Suhu {{ $handoverCard['latest_temp'] }} | Nyeri {{ $handoverCard['latest_pain'] }} | Tren: {{ $handoverCard['trend_label'] }}</div>

                            @if (! empty($vitalLogs))
                                <div class="log border-t border-slate-200 pt-2.5">
                                    <strong>Log Pemantauan:</strong>
                                    <ul class="mt-1 space-y-1 text-[11px] text-slate-700">
                                        @foreach ($vitalLogs as $v)
                                            <li>• [{{ $v['time'] }}] Suhu: {{ $v['temp'] }} | Nyeri: {{ $v['pain'] }}{{ ($v['note'] ?? '') !== '' ? ' — ' . $v['note'] : '' }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="log space-y-1.5 border-t border-slate-200 pt-3 font-mono text-[11px]">
                                @foreach ($messages as $m)
                                    @php $ts = ($prefIncludeTimestamps && ! empty($m->created_at)) ? "[{$m->created_at}] " : ''; @endphp
                                    <div>{{ $ts }}[{{ strtoupper($m->sender_role) }}] {{ $m->content }}</div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script>
        function printFaskesCard() {
            const card = document.getElementById('faskes-card-print');
            if (!card) return;
            const win = window.open('', '_blank', 'width=820,height=900');
            if (!win) {
                window.print();
                return;
            }
            win.document.write(`
                <!doctype html>
                <html>
                <head>
                    <meta charset="utf-8">
                    <title>Kartu Siap Bawa Faskes — CekSehat</title>
                    <style>
                        body { font-family: system-ui, -apple-system, sans-serif; margin: 24px; color: #0f172a; }
                        .card { border: 1px solid #b9cddc; border-radius: 16px; overflow: hidden; }
                        .head { background: #5f8fae; color: #fff; padding: 14px 20px; font-weight: 800; font-size: 14px; }
                        .body { padding: 20px; font-size: 12px; line-height: 1.5; }
                        .row { margin-bottom: 8px; }
                        .log { margin-top: 12px; padding-top: 12px; border-top: 1px solid #e2e8f0; font-family: ui-monospace, monospace; font-size: 11px; }
                        .log div { margin-bottom: 6px; }
                    </style>
                </head>
                <body>${card.innerHTML}</body>
                </html>
            `);
            win.document.close();
            win.focus();
            setTimeout(() => { win.print(); win.close(); }, 250);
        }
    </script>
</div>
