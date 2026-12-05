<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIP-Bidan Evi Yuzana Ihsan')</title>

    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='9' fill='%230e4b42'/%3E%3Cpath d='M16 24s-7-4.2-7-9a4 4 0 0 1 7-2.6A4 4 0 0 1 23 15c0 4.8-7 9-7 9z' fill='%23f0b199'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        serif: ['"Instrument Serif"', 'Georgia', 'serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        linen: '#E7F1EB',
                        paper: '#FBFDFC',
                        sand: '#CFE2D8',
                        ink: '#16241F',
                        pine: {
                            DEFAULT: '#0E4B42',
                            deep: '#08332C',
                            light: '#146054',
                            wash: '#E8F2EF',
                        },
                        clay: {
                            DEFAULT: '#B85234',
                            deep: '#933F26',
                            wash: '#FBECE5',
                        },
                        gold: {
                            DEFAULT: '#9A6F1C',
                            wash: '#FBF3E3',
                        },
                        sky: {
                            DEFAULT: '#3E5B8C',
                            wash: '#EDF1F9',
                        },
                    },
                }
            }
        }
    </script>
    <link rel="stylesheet" href="{{ asset('css/sip-ui.css') }}?v={{ @filemtime(public_path('css/sip-ui.css')) ?: 1 }}">
    <noscript>
        <style>
            .scroll-reveal { opacity: 1 !important; transform: none !important; }
        </style>
    </noscript>
</head>
<body x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">

<div id="scroll-progress"></div>

<div class="app-shell">
    {{-- Backdrop mobile --}}
    <div x-show="sidebarOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="app-backdrop lg:hidden"></div>

    {{-- Sidebar --}}
    <aside class="sidebar" :class="sidebarOpen ? 'is-open' : ''">
        <div class="brand">
            <div class="brand-badge">
                @if(auth()->user()?->foto_profil)
                    <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" alt="Foto {{ auth()->user()->name }}">
                @else
                    E
                @endif
            </div>
            <div class="min-w-0 flex-1">
                <p class="brand-name truncate">Bidan Evi Yuzana Ihsan</p>
                <p class="brand-sub truncate">SIPB 441/06/D.15/2018</p>
            </div>
            <button type="button" @click="sidebarOpen = false"
                    class="lg:hidden p-1.5 rounded-lg text-white/60 hover:text-white hover:bg-white/10 transition-colors"
                    aria-label="Tutup menu">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="sidebar-nav">
            <p class="nav-label">Menu Utama</p>

            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z"/></svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('kunjungan.index') }}" class="nav-link {{ request()->routeIs('kunjungan.index') ? 'is-active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6M9 17h4"/></svg>
                <span>Data Pasien</span>
            </a>

            <a href="{{ route('kunjungan.ulang') }}" class="nav-link {{ request()->routeIs('kunjungan.ulang') ? 'is-active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Kunjungan Ulang</span>
            </a>

            <p class="nav-label">Periode &amp; Analisis</p>

            <a href="{{ route('rekap.tahun') }}" class="nav-link {{ request()->routeIs('rekap.tahun') ? 'is-active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Rekap Tahunan</span>
                <span class="nav-badge">2026+</span>
            </a>

            <a href="{{ route('rekap.bandingkan') }}" class="nav-link {{ request()->routeIs('rekap.bandingkan') ? 'is-active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7"/></svg>
                <span>Bandingkan Bulan</span>
            </a>

            <p class="nav-label">Akun</p>

            <a href="{{ route('profil.index') }}" class="nav-link {{ request()->routeIs('profil.*') ? 'is-active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span>Profil Bidan</span>
            </a>
        </nav>

        <div class="sidebar-foot">
            <div class="sidebar-user">
                <div class="avatar avatar--sm bg-white/10 border-white/15 text-white/90">
                    {{ strtoupper(substr(auth()->user()->name ?? 'E', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-[.74rem] font-semibold text-white truncate">{{ auth()->user()->name ?? 'Bidan Evi' }}</p>
                    <p class="text-[.58rem] font-mono text-white/45 truncate">{{ auth()->user()->email ?? 'bidan@evi.id' }}</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Keluar Sistem</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten --}}
    <div class="app-main">
        <header id="main-header" class="topbar">
            <div class="flex items-center gap-2.5 min-w-0">
                <button type="button" @click="sidebarOpen = true" class="icon-btn lg:hidden shrink-0" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <div class="min-w-0">
                    <div class="page-eyebrow">
                        <span class="dot"></span>
                        <span class="hidden sm:inline">Praktek Bidan Evi</span>
                        <span class="hidden sm:inline text-stone-300">/</span>
                        <span id="live-eyebrow-date">{{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('l, d M Y') }}</span>
                    </div>
                    <h1 class="page-title truncate">@yield('header_title', 'Rekap Data Pasien')</h1>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <div class="hidden xl:block">
                    <span class="topbar-date" id="live-topbar-date">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span id="live-topbar-text">{{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</span>
                    </span>
                </div>

                <a href="{{ route('kunjungan.index', ['tambah' => 1]) }}" class="btn btn-primary">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span class="hidden sm:inline">Catat Kunjungan</span>
                    <span class="sm:hidden max-[429px]:hidden">Tambah</span>
                </a>

                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button type="button" class="user-chip" @click="open = !open" :aria-expanded="open" aria-label="Menu akun">
                        @if(auth()->user()?->foto_profil)
                            <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" alt="Foto profil" class="rounded-full object-cover">
                        @else
                            <div class="avatar">
                                {{ strtoupper(substr(auth()->user()->name ?? 'E', 0, 1)) }}
                            </div>
                        @endif
                        <span class="hidden md:block text-left leading-tight pl-0.5">
                            <span class="block text-[.72rem] font-semibold text-ink truncate max-w-[8.5rem]">{{ auth()->user()->name ?? 'Bidan Evi' }}</span>
                            <span class="block text-[.58rem] font-mono text-stone-400">{{ auth()->user()?->roleLabel() ?? 'Bidan' }}</span>
                        </span>
                        <svg class="hidden md:block w-3.5 h-3.5 text-stone-400 mr-1 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                    </button>

                    <div x-show="open" x-cloak x-transition class="user-menu anim-pop">
                        <div class="user-menu__head">
                            <p class="text-[.78rem] font-semibold text-ink truncate">{{ auth()->user()->name ?? 'Bidan Evi' }}</p>
                            <p class="text-[.62rem] font-mono text-stone-400 truncate">{{ auth()->user()->email ?? 'bidan@evi.id' }}</p>
                        </div>
                        <a href="{{ route('profil.index') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Profil &amp; Foto
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="is-danger">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Keluar Sistem
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Toast notifikasi --}}
        <div class="toast-stack">
            @if(session('success'))
                <div class="toast" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5200)"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2">
                    <span class="toast__icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    <span class="pt-0.5">{{ session('success') }}</span>
                    <button type="button" class="toast__close" @click="show = false" aria-label="Tutup">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="toast toast--error" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 9000)"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2">
                    <span class="toast__icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L2.4 18a2 2 0 001.7 3h15.8a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
                    </span>
                    <span class="pt-0.5">
                        @foreach($errors->all() as $error)
                            <span class="block">{{ $error }}</span>
                        @endforeach
                    </span>
                    <button type="button" class="toast__close" @click="show = false" aria-label="Tutup">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif
        </div>

        <main class="app-content">
            @yield('content')
        </main>
    </div>
</div>

<script>
    (function () {
        const bar = document.getElementById('scroll-progress');
        const header = document.getElementById('main-header');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let observer = null;

        function onScroll() {
            const y = window.scrollY || 0;
            const total = document.documentElement.scrollHeight - window.innerHeight;
            if (bar) bar.style.width = (total > 0 ? Math.min(100, (y / total) * 100) : 0) + '%';
            if (header) header.classList.toggle('is-scrolled', y > 10);
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        function countUp(el) {
            const target = parseFloat(el.dataset.count || '0');
            if (!isFinite(target)) return;
            if (reduceMotion) { el.textContent = target.toLocaleString('id-ID'); return; }
            const duration = 850;
            const start = performance.now();
            function tick(now) {
                const p = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.round(target * eased).toLocaleString('id-ID');
                if (p < 1) requestAnimationFrame(tick);
            }
            requestAnimationFrame(tick);
        }

        window.initScrollReveal = function () {
            if (observer) observer.disconnect();

            if (reduceMotion) {
                document.querySelectorAll('.scroll-reveal').forEach((el) => el.classList.add('is-visible'));
                document.querySelectorAll('[data-count]').forEach(countUp);
                return;
            }

            observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        entry.target.querySelectorAll('[data-count]').forEach((el) => {
                            if (!el.dataset.done) { el.dataset.done = '1'; countUp(el); }
                        });
                    } else {
                        entry.target.classList.remove('is-visible');
                    }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -20px 0px' });

            document.querySelectorAll('.scroll-reveal').forEach((el, idx) => {
                const custom = el.dataset.revealDelay !== undefined ? Number(el.dataset.revealDelay) : null;
                el.style.transitionDelay = (custom !== null && isFinite(custom) ? custom : Math.min((idx % 10) * 40, 240)) + 'ms';
                observer.observe(el);
            });

            document.querySelectorAll('[data-count]').forEach((el) => {
                if (!el.closest('.scroll-reveal')) countUp(el);
            });
        };

        document.addEventListener('DOMContentLoaded', window.initScrollReveal);

        // Sinkronisasi hari & tanggal otomatis sesuai kalender dunia (Asia/Jakarta)
        function updateWorldClock() {
            const now = new Date();
            const shortFmt = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                weekday: 'long',
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            }).format(now);
            const fullFmt = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                weekday: 'long',
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            }).format(now);
            const timeFmt = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            }).format(now).replace('.', ':');

            const eyebrowEl = document.getElementById('live-eyebrow-date');
            if (eyebrowEl) eyebrowEl.textContent = shortFmt;

            const topbarEl = document.getElementById('live-topbar-text');
            if (topbarEl) topbarEl.textContent = fullFmt + ' • ' + timeFmt + ' WIB';
        }
        document.addEventListener('DOMContentLoaded', () => {
            updateWorldClock();
            setInterval(updateWorldClock, 15000);
        });
    })();
</script>
@stack('scripts')
</body>
</html>
