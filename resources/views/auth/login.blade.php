<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Praktek Bidan Evi Yuzana Ihsan</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='9' fill='%230e4b42'/%3E%3Cpath d='M16 24s-7-4.2-7-9a4 4 0 0 1 7-2.6A4 4 0 0 1 23 15c0 4.8-7 9-7 9z' fill='%23f0b199'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/sip-ui.css') }}?v={{ @filemtime(public_path('css/sip-ui.css')) ?: 1 }}">
</head>
<body>
<div class="login">

    {{-- Panel brand --}}
    <aside class="login__brand">
        <div class="flex items-center gap-3">
            <span class="brand-badge">E</span>
            <div>
                <p class="text-[.8rem] font-semibold text-white">Bidan Evi Yuzana Ihsan</p>
                <p class="font-mono text-[.58rem] tracking-[.08em] text-white/50">SIPB 441/06/D.15/2018</p>
            </div>
        </div>

        <div class="max-w-lg py-10">
            <span class="login__brand-badge">
                <span class="h-1.5 w-1.5 rounded-full bg-[#f0b199]"></span>
                Sistem Rekam Medis Kebidanan
            </span>
            <h1 class="mt-5">Catatan pasien yang <em>rapi</em>, pelayanan yang lebih tenang.</h1>
            <p class="mt-5 max-w-md text-[.82rem] leading-relaxed text-white/60">
                Gantikan buku register fisik dengan pencatatan digital: filter nama, usia, dan alamat dalam hitungan detik,
                lengkap dengan perhitungan HPL otomatis.
            </p>

            <div class="mt-8 space-y-4">
                <div class="login__feature">
                    <span class="login__feature-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <div>
                        <p class="font-semibold text-white/90">Rekap 12 bulan, 2026–2050</p>
                        <p class="text-[.74rem] text-white/50">Bandingkan periode antar tahun berdampingan.</p>
                    </div>
                </div>
                <div class="login__feature">
                    <span class="login__feature-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-4.4-7-10a4 4 0 017-2.6A4 4 0 0119 11c0 5.6-7 10-7 10z"/></svg>
                    </span>
                    <div>
                        <p class="font-semibold text-white/90">HPL / TP otomatis</p>
                        <p class="text-[.74rem] text-white/50">Rumus Naegele dihitung saat HPHT diisi.</p>
                    </div>
                </div>
                <div class="login__feature">
                    <span class="login__feature-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.5-3 7.6-7 9-4-1.4-7-4.5-7-9V7l7-4z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/></svg>
                    </span>
                    <div>
                        <p class="font-semibold text-white/90">Data pasien terlindungi</p>
                        <p class="text-[.74rem] text-white/50">Akses hanya untuk akun bidan terautentikasi.</p>
                    </div>
                </div>
            </div>
        </div>

        <p class="font-mono text-[.58rem] tracking-[.08em] text-white/35">
            &copy; {{ date('Y') }} PRAKTEK BIDAN EVI YUZANA IHSAN, AMD.KEB
        </p>
    </aside>

    {{-- Panel form --}}
    <main class="login__panel">
        <div class="login__form" x-data="{
            showPass: false,
            loading: false,
            role: '{{ old('role', 'bidan') }}',
            email: '{{ old('email', 'bidan@evi.id') }}',
            pilihPeran(r) {
                this.role = r;
                if (this.email === 'bidan@evi.id' || this.email === 'asisten@evi.id' || !this.email) {
                    this.email = (r === 'asisten') ? 'asisten@evi.id' : 'bidan@evi.id';
                }
            }
        }">

            <div class="mb-7 flex items-center gap-3 lg:hidden">
                <span class="brand-badge brand-badge--light">E</span>
                <div>
                    <p class="text-[.82rem] font-semibold text-ink">Bidan Evi Yuzana Ihsan</p>
                    <p class="font-mono text-[.58rem] tracking-[.08em] text-stone-400">SIPB 441/06/D.15/2018</p>
                </div>
            </div>

            <span class="eyebrow">Portal Klinik</span>
            <h2 class="mt-1 font-serif text-[2rem] leading-tight text-ink">Selamat datang kembali</h2>
            <p class="mt-1.5 text-[.8rem] text-stone-500">Pilih peran akun lalu masuk untuk mengelola data pasien.</p>

            {{-- Pilihan Peran Login: Bidan / Asisten --}}
            <div class="mt-5 grid grid-cols-2 gap-2 rounded-xl border border-sand bg-linen/60 p-1">
                <button type="button" @click="pilihPeran('bidan')"
                        :class="role === 'bidan' ? 'bg-pine text-white shadow-sm' : 'text-stone-600 hover:text-ink'"
                        class="rounded-lg px-3 py-2 text-xs font-semibold transition-all duration-200">
                    Bidan Utama
                </button>
                <button type="button" @click="pilihPeran('asisten')"
                        :class="role === 'asisten' ? 'bg-pine text-white shadow-sm' : 'text-stone-600 hover:text-ink'"
                        class="rounded-lg px-3 py-2 text-xs font-semibold transition-all duration-200">
                    Asisten Bidan
                </button>
            </div>

            @if($errors->any())
                <div class="mt-5 flex items-start gap-2 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2.5 text-[.75rem] text-rose-800">
                    <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L2.4 18a2 2 0 001.7 3h15.8a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="mt-5 space-y-4"
                  @submit="loading = true">
                @csrf
                <input type="hidden" name="role" x-model="role">

                <div class="field">
                    <label class="label" for="email">Gmail / Email</label>
                    <div class="input-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.9 5.3a2 2 0 002.2 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <input id="email" type="email" name="email" x-model="email" required
                               autocomplete="username" class="input" placeholder="nama@gmail.com">
                    </div>
                </div>

                <div class="field">
                    <label class="label" for="password">Kata Sandi</label>
                    <div class="relative">
                        <div class="input-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 118 0v3"/></svg>
                            <input id="password" :type="showPass ? 'text' : 'password'" name="password" value="password123" required
                                   autocomplete="current-password" class="input pr-10" placeholder="••••••••">
                        </div>
                        <button type="button" @click="showPass = !showPass"
                                class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md p-1.5 text-stone-400 transition-colors hover:bg-stone-100 hover:text-stone-700"
                                :aria-label="showPass ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'">
                            <svg x-show="!showPass" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg x-show="showPass" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6A3 3 0 0012 15a3 3 0 002.4-1.2M6.6 6.6C4.2 8.3 2.5 12 2.5 12S6 18.5 12 18.5c1.7 0 3.2-.5 4.5-1.2M9.9 5.8c.7-.2 1.4-.3 2.1-.3 6 0 9.5 6.5 9.5 6.5s-1 2-2.8 3.7"/></svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-2 pt-0.5">
                    <label class="flex cursor-pointer items-center gap-2 text-[.72rem] text-stone-600">
                        <input type="checkbox" name="remember"
                               class="h-4 w-4 rounded border-sand text-pine focus:ring-pine/25"
                               style="accent-color:#0E4B42">
                        Ingat sesi saya
                    </label>
                    <span class="font-mono text-[.58rem] text-stone-400">Akses terenkripsi</span>
                </div>

                <button type="submit" class="btn btn-primary w-full !py-2.5" :disabled="loading">
                    <svg x-show="!loading" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h6a3 3 0 013 3v1"/></svg>
                    <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".25" stroke-width="3"/><path d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    <span x-text="loading ? 'Memverifikasi...' : 'Masuk ke Sistem'">Masuk ke Sistem</span>
                </button>
            </form>

            <p class="mt-6 flex items-start gap-2 rounded-xl border border-sand bg-white/60 px-3 py-2.5 text-[.68rem] leading-relaxed text-stone-500">
                <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-pine" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 3a9 9 0 100 18 9 9 0 000-18z"/></svg>
                <span>Untuk keperluan demonstrasi, kolom email dan kata sandi sudah terisi otomatis. Ganti kredensial ini saat digunakan di tempat praktek.</span>
            </p>
        </div>
    </main>
</div>
</body>
</html>
