<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk / Daftar — CekSehat Triage</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body
    class="min-h-screen text-slate-900 antialiased"
    style="background: radial-gradient(circle at 85% 0%, #eef4f9 0%, #dce8f2 52%, #cfdce8 100%);"
>
    @php
        $activeTab = ($tab ?? 'login') === 'register' ? 'register' : 'login';
    @endphp

    <div class="mx-auto flex min-h-screen max-w-4xl flex-col justify-center px-4 py-10 sm:px-6">
        <div class="mb-6 flex items-center justify-between">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-xs font-bold text-[#2e5874] hover:underline">
                ← Kembali ke Landing Page
            </a>
            <div class="inline-flex rounded-full border border-[#b9cddc] bg-white/90 p-1 text-xs font-bold">
                <a
                    href="{{ route('login') }}"
                    class="rounded-full px-4 py-1.5 transition {{ $activeTab === 'login' ? 'bg-[#5f8fae] text-white' : 'text-slate-600 hover:text-slate-900' }}"
                >
                    Masuk
                </a>
                <a
                    href="{{ route('register.form') }}"
                    class="rounded-full px-4 py-1.5 transition {{ $activeTab === 'register' ? 'bg-[#5f8fae] text-white' : 'text-slate-600 hover:text-slate-900' }}"
                >
                    Daftar
                </a>
            </div>
        </div>

        <div class="rounded-[2rem] border border-[#c7d8e5] bg-white/95 p-6 shadow-xl shadow-slate-900/5 sm:p-9">
            @if (session('status'))
                <div class="mb-4 rounded-2xl border border-[#9db7cb] bg-[#eef4f9] px-4 py-3 text-xs font-semibold text-[#2e5874]">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs font-semibold text-amber-900">
                    {{ $errors->first() }}
                </div>
            @endif

            @if ($activeTab === 'login')
                <div class="max-w-md space-y-5">
                    <div>
                        <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#4a7896]">CekSehat Triage</div>
                        <h1 class="mt-1 text-2xl font-extrabold text-slate-900">Masuk ke Workspace</h1>
                        <p class="mt-1 text-xs text-slate-600">Masukkan email dan password akun kamu.</p>
                    </div>

                    <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700">Email</label>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="nama@email.com"
                                class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-[#f4f8fb] px-4 py-3 text-sm text-slate-900 focus:border-[#5f8fae] focus:bg-white focus:outline-none"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700">Password</label>
                            <input
                                type="password"
                                name="password"
                                required
                                placeholder="Masukkan password"
                                class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-[#f4f8fb] px-4 py-3 text-sm text-slate-900 focus:border-[#5f8fae] focus:bg-white focus:outline-none"
                            >
                        </div>
                        <button
                            type="submit"
                            class="w-full rounded-full bg-[#5f8fae] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#4a7896]"
                        >
                            Masuk ke Workspace
                        </button>
                    </form>

                    <div class="border-t border-slate-100 pt-4 text-xs text-slate-600">
                        Belum punya akun? <a href="{{ route('register.form') }}" class="font-bold text-[#2e5874] hover:underline">Daftar di sini</a>
                    </div>
                </div>
            @else
                <div class="max-w-md space-y-5">
                    <div>
                        <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#4a7896]">CekSehat Triage</div>
                        <h1 class="mt-1 text-2xl font-extrabold text-slate-900">Daftar Akun Baru</h1>
                        <p class="mt-1 text-xs text-slate-600">Buat akun baru dan langsung masuk ke workspace.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700">Nama Lengkap</label>
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                placeholder="Nama lengkap"
                                class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-[#f4f8fb] px-4 py-3 text-sm text-slate-900 focus:border-[#5f8fae] focus:bg-white focus:outline-none"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700">Email</label>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="nama@email.com"
                                class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-[#f4f8fb] px-4 py-3 text-sm text-slate-900 focus:border-[#5f8fae] focus:bg-white focus:outline-none"
                            >
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-bold text-slate-700">Password</label>
                                <input
                                    type="password"
                                    name="password"
                                    required
                                    placeholder="Min. 8 karakter"
                                    class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-[#f4f8fb] px-4 py-3 text-sm text-slate-900 focus:border-[#5f8fae] focus:bg-white focus:outline-none"
                                >
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700">Ulangi Password</label>
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    placeholder="Ulangi password"
                                    class="mt-1.5 w-full rounded-2xl border border-[#b9cddc] bg-[#f4f8fb] px-4 py-3 text-sm text-slate-900 focus:border-[#5f8fae] focus:bg-white focus:outline-none"
                                >
                            </div>
                        </div>
                        <button
                            type="submit"
                            class="w-full rounded-full bg-[#5f8fae] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#4a7896]"
                        >
                            Daftar & Masuk
                        </button>
                    </form>

                    <div class="border-t border-slate-100 pt-4 text-xs text-slate-600">
                        Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-[#2e5874] hover:underline">Masuk di sini</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
