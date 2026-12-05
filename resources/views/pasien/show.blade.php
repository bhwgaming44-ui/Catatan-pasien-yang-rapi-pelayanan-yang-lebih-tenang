@extends('layouts.app')

@section('title', ($pasien->nama_lengkap ?? 'Pasien') . ' — Detail Pasien')
@section('header_title', 'Detail Pasien')

@php
    $nama = $pasien->nama_lengkap ?? 'Pasien';
    $inisial = strtoupper(substr(preg_replace('/^(Ny\.|Nn\.|Tn\.|An\.|By\.)\s*/i', '', $nama), 0, 2) ?: substr($nama, 0, 2));
    $satuan = $pasien->satuan_usia ?: 'tahun';
    $usia = $pasien->usia ? $pasien->usia . ' ' . $satuan : null;
    $sisaHari = $kontrolBerikutnya
        ? (int) today()->diffInDays($kontrolBerikutnya->tgl_kunjungan_ulang, false)
        : null;
    $chipLayanan = collect(['UMUM', 'ANC', 'KB', 'IMUNISASI'])
        ->filter(fn ($l) => ($jumlahLayanan[$l] ?? 0) > 0);
@endphp

@section('content')
<div class="space-y-5">

    {{-- Breadcrumb + aksi --}}
    <div class="flex flex-wrap items-center justify-between gap-2">
        <a href="{{ route('kunjungan.index') }}" class="btn btn-outline btn-sm">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke data pasien
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="window.print()" class="btn btn-outline btn-sm">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V3h12v6M6 18H4a2 2 0 01-2-2v-3a2 2 0 012-2h16a2 2 0 012 2v3a2 2 0 01-2 2h-2M6 14h12v7H6v-7z"/></svg>
                Cetak
            </button>
            <a href="{{ route('kunjungan.index', ['tambah' => 1, 'pasien_id' => $pasien->id]) }}" class="btn btn-primary btn-sm">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Catat kunjungan
            </a>
        </div>
    </div>

    {{-- Hero pasien --}}
    <section class="hero patient-hero scroll-reveal">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div class="flex min-w-0 items-start gap-3.5">
                <div class="patient-avatar shrink-0">{{ $inisial }}</div>

                <div class="min-w-0">
                    <span class="hero-eyebrow">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#8dd3bd]"></span>
                        Profil Pasien
                    </span>
                    <h2 class="truncate">{{ $nama }}</h2>

                    <p class="lead flex flex-wrap items-center gap-x-2 gap-y-1">
                        <span>{{ $usia ?? 'Usia belum diisi' }}</span>
                        <span class="text-white/25">•</span>
                        <span class="truncate">{{ $pasien->alamat ?: 'Alamat belum diisi' }}</span>
                    </p>

                    <div class="mt-2.5 flex flex-wrap items-center gap-1.5">
                        <span class="patient-tag">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Terdaftar
                            {{ $pertama?->tgl_kunjungan?->locale('id')->translatedFormat('M Y') ?? '—' }}
                        </span>
                        @foreach($chipLayanan as $l)
                            <span class="patient-tag patient-tag--{{ strtolower($l) }}">{{ $l }} · {{ $jumlahLayanan[$l] }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <span class="patient-tag">ID #{{ str_pad($pasien->id, 4, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>

        {{-- Statistik ringkas --}}
        <div class="patient-stats">
            <div class="patient-stat">
                <span class="patient-stat__label">Total kunjungan</span>
                <span class="patient-stat__value">{{ $totalKunjungan }}<span class="patient-stat__unit">x</span></span>
                <span class="patient-stat__sub">sejak {{ $pertama?->tgl_kunjungan?->locale('id')->translatedFormat('M Y') ?? '—' }}</span>
            </div>
            <div class="patient-stat">
                <span class="patient-stat__label">Kunjungan terakhir</span>
                <span class="patient-stat__value">{{ $terakhir?->tgl_kunjungan?->locale('id')->translatedFormat('d M Y') ?? '—' }}</span>
                <span class="patient-stat__sub">{{ $terakhir?->jenis_layanan ? ($labelLayanan[$terakhir->jenis_layanan] ?? $terakhir->jenis_layanan) : 'Belum ada kunjungan' }}</span>
            </div>
            <div class="patient-stat">
                <span class="patient-stat__label">Kontrol berikutnya</span>
                <span class="patient-stat__value">{{ $kontrolBerikutnya?->tgl_kunjungan_ulang?->locale('id')->translatedFormat('d M Y') ?? 'Belum dijadwalkan' }}</span>
                <span class="patient-stat__sub">
                    @if($sisaHari === 0)
                        Hari ini
                    @elseif($sisaHari !== null && $sisaHari > 0)
                        {{ $sisaHari }} hari lagi
                    @else
                        Tidak ada jadwal mendatang
                    @endif
                </span>
            </div>
            <div class="patient-stat">
                <span class="patient-stat__label">Layanan dominan</span>
                <span class="patient-stat__value">{{ $layananDominan ? ($labelLayanan[$layananDominan] ?? $layananDominan) : '—' }}</span>
                <span class="patient-stat__sub">{{ $layananDominan ? ($jumlahLayanan[$layananDominan] ?? 0) . ' kunjungan' : 'Belum ada data' }}</span>
            </div>
        </div>
    </section>

    <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_21rem]">
        {{-- Riwayat kunjungan --}}
        <div class="order-2 space-y-5 xl:order-1">
            <div class="card scroll-reveal" x-data="riwayatApp()">
                <div class="card__head flex-wrap">
                    <div class="flex items-center gap-2.5">
                        <span class="icon-tile">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div>
                            <h2 class="section-title text-[1.12rem]">Riwayat Kunjungan</h2>
                            <p class="text-[.66rem] text-stone-500">
                                <span x-text="hasil.length"></span> dari {{ $totalKunjungan }} catatan · klinis lengkap
                            </p>
                        </div>
                    </div>

                    <div class="relative w-full sm:w-52">
                        <svg class="absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                        <input type="text" x-model="q" placeholder="Cari keluhan, diagnosa..." class="input input--sm pl-8" aria-label="Cari riwayat kunjungan">
                    </div>
                </div>

                <div class="card__body">
                    <div class="mb-4 flex flex-wrap items-center gap-1.5">
                        <button type="button" class="chip" :class="filter === 'ALL' ? 'is-active' : ''" @click="filter = 'ALL'">
                            Semua
                            <span class="chip-count">{{ $totalKunjungan }}</span>
                        </button>
                        @foreach($chipLayanan as $l)
                            <button type="button" class="chip" :class="filter === '{{ $l }}' ? 'is-active' : ''" @click="filter = '{{ $l }}'">
                                {{ $labelLayanan[$l] ?? $l }}
                                <span class="chip-count">{{ $jumlahLayanan[$l] }}</span>
                            </button>
                        @endforeach
                    </div>

                    <div class="visit-list">
                        <template x-for="k in hasil" :key="k.id">
                            <article class="visit">
                                <div class="visit__rail">
                                    <span class="visit__dot" :class="'is-' + k.layanan.toLowerCase()"></span>
                                </div>

                                <div class="visit__body">
                                    <div class="visit__head">
                                        <div class="visit__datebox">
                                            <span class="visit__day" x-text="k.hari"></span>
                                            <span class="visit__month" x-text="k.bulan"></span>
                                            <span class="visit__year" x-text="k.tahun"></span>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="visit__title" x-text="'Kunjungan ' + k.layanan"></p>
                                            <p class="visit__sub" x-text="k.tanggal"></p>
                                        </div>
                                        <span class="badge shrink-0" :class="'badge-' + k.layanan.toLowerCase()" x-text="k.layanan"></span>
                                    </div>

                                    <dl class="visit__grid">
                                        <div class="col-span-2" x-show="k.keluhan">
                                            <dt>Keluhan</dt>
                                            <dd x-text="k.keluhan"></dd>
                                        </div>
                                        <div x-show="k.diagnosa">
                                            <dt>Diagnosa</dt>
                                            <dd x-text="k.diagnosa"></dd>
                                        </div>
                                        <div x-show="k.terapi">
                                            <dt>Terapi</dt>
                                            <dd x-text="k.terapi"></dd>
                                        </div>
                                        <div class="col-span-2" x-show="k.hpht || k.hpl">
                                            <dt>HPHT &rarr; HPL/TP</dt>
                                            <dd class="font-mono text-[.74rem]">
                                                <span x-text="k.hpht || '—'"></span>
                                                <span class="mx-1 text-stone-300">&rarr;</span>
                                                <b class="font-semibold text-clay-deep" x-text="k.hpl || '—'"></b>
                                            </dd>
                                        </div>
                                        <div class="col-span-2" x-show="k.catatan">
                                            <dt>Catatan klinis</dt>
                                            <dd x-text="k.catatan"></dd>
                                        </div>
                                        <div class="col-span-2" x-show="!k.keluhan && !k.diagnosa && !k.terapi && !k.catatan">
                                            <dd class="text-stone-400">Tidak ada catatan keluhan pada kunjungan ini.</dd>
                                        </div>
                                    </dl>

                                    <div class="visit__foot" x-show="k.kontrol">
                                        <span class="text-ink-3">Kontrol ulang</span>
                                        <span class="badge" :class="k.kontrol_class" x-text="k.kontrol_label"></span>
                                        <span class="italic text-stone-400" x-show="k.kontrol_lewat">jadwal sudah lewat</span>
                                    </div>
                                </div>
                            </article>
                        </template>
                    </div>

                    <div class="empty-state" x-show="hasil.length === 0" x-cloak>
                        <span class="empty-state__icon">
                            <svg fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                        </span>
                        <p class="text-[.84rem] font-semibold text-stone-700">Tidak ada riwayat yang cocok</p>
                        <p class="max-w-[20rem] text-[.72rem] text-stone-500">Coba ganti kata kunci atau pilih "Semua" untuk melihat seluruh kunjungan.</p>
                        <button type="button" class="btn btn-soft btn-sm mt-1" @click="filter = 'ALL'; q = ''">Tampilkan semua</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Identitas & ringkasan klinis --}}
        <aside class="order-1 space-y-5 xl:order-2">
            <div class="card scroll-reveal">
                <div class="card__head">
                    <div class="flex items-center gap-2.5">
                        <span class="icon-tile">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        <div>
                            <h2 class="section-title text-[1.05rem]">Identitas Lengkap</h2>
                            <p class="text-[.64rem] text-stone-500">Data induk pasien</p>
                        </div>
                    </div>
                </div>

                <div class="card__body">
                    <dl class="identity">
                        <div class="identity__row">
                            <dt>Nama lengkap</dt>
                            <dd>{{ $nama }}</dd>
                        </div>
                        <div class="identity__row">
                            <dt>Usia</dt>
                            <dd class="{{ $usia ? '' : 'is-empty' }}">{{ $usia ?? 'Belum diisi' }}</dd>
                        </div>
                        <div class="identity__row">
                            <dt>Alamat</dt>
                            <dd class="{{ $pasien->alamat ? '' : 'is-empty' }}">{{ $pasien->alamat ?: 'Belum diisi' }}</dd>
                        </div>
                        <div class="identity__row">
                            <dt>Nama suami / orang tua</dt>
                            <dd class="{{ $pasien->nama_suami_ortu ? '' : 'is-empty' }}">{{ $pasien->nama_suami_ortu ?: 'Belum diisi' }}</dd>
                        </div>
                        <div class="identity__row">
                            <dt>Nomor rekam (ID)</dt>
                            <dd class="font-mono">{{ str_pad($pasien->id, 4, '0', STR_PAD_LEFT) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            @if($ancTerakhir || $kontrolTerakhir)
                <div class="card scroll-reveal">
                    <div class="card__head">
                        <div class="flex items-center gap-2.5">
                            <span class="icon-tile icon-tile--clay">
                                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </span>
                            <div>
                                <h2 class="section-title text-[1.05rem]">Ringkasan Klinis</h2>
                                <p class="text-[.64rem] text-stone-500">Kehamilan &amp; jadwal kontrol</p>
                            </div>
                        </div>
                    </div>

                    <div class="card__body space-y-2.5">
                        @if($ancTerakhir?->hpht)
                            <div class="clinic-box">
                                <dt>HPHT terakhir</dt>
                                <dd class="font-mono">{{ $ancTerakhir->hpht->format('d/m/Y') }}</dd>
                                <span class="clinic-box__note">
                                    {{ $ancTerakhir->tgl_kunjungan?->locale('id')->translatedFormat('d M Y') }}
                                </span>
                            </div>
                            <div class="clinic-box clinic-box--accent">
                                <dt>HPL / Taksiran Persalinan</dt>
                                <dd class="font-mono text-clay-deep">{{ $ancTerakhir->hpl_tp?->format('d/m/Y') ?? '—' }}</dd>
                                <span class="clinic-box__note">
                                    @if($usiaKehamilan !== null)
                                        Usia kehamilan ± {{ $usiaKehamilan }} minggu
                                    @else
                                        Rumus Naegele otomatis
                                    @endif
                                </span>
                            </div>
                        @endif

                        @if($kontrolBerikutnya)
                            <div class="clinic-box">
                                <dt>Kontrol berikutnya</dt>
                                <dd class="font-mono">
                                    {{ $kontrolBerikutnya->tgl_kunjungan_ulang->locale('id')->translatedFormat('d M Y') }}
                                </dd>
                                <span class="clinic-box__note">
                                    {{ $sisaHari === 0 ? 'Dijadwalkan hari ini' : ($sisaHari . ' hari lagi') }}
                                    · {{ $labelLayanan[$kontrolBerikutnya->jenis_layanan] ?? $kontrolBerikutnya->jenis_layanan }}
                                </span>
                            </div>
                        @endif

                        @if($kontrolTerakhir)
                            <div class="clinic-box clinic-box--muted">
                                <dt>Kontrol terakhir tercatat</dt>
                                <dd class="font-mono">{{ $kontrolTerakhir->tgl_kunjungan_ulang->format('d/m/Y') }}</dd>
                                <span class="clinic-box__note">
                                    {{ $labelLayanan[$kontrolTerakhir->jenis_layanan] ?? $kontrolTerakhir->jenis_layanan }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Distribusi layanan --}}
            <div class="card scroll-reveal">
                <div class="card__head">
                    <div class="flex items-center gap-2.5">
                        <span class="icon-tile">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-6m4 6V7m4 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </span>
                        <div>
                            <h2 class="section-title text-[1.05rem]">Distribusi Layanan</h2>
                            <p class="text-[.64rem] text-stone-500">{{ $totalKunjungan }} kunjungan tercatat</p>
                        </div>
                    </div>
                </div>

                <div class="card__body space-y-2">
                    @foreach($labelLayanan as $kode => $label)
                        @php
                            $jml = $jumlahLayanan[$kode] ?? 0;
                            $persen = $totalKunjungan > 0 ? round($jml / $totalKunjungan * 100) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between gap-2 text-[.7rem]">
                                <span class="font-medium text-stone-700">{{ $label }}</span>
                                <span class="font-mono text-stone-500">{{ $jml }} · {{ $persen }}%</span>
                            </div>
                            <div class="svc-bar">
                                <span class="svc-bar__fill svc-bar__fill--{{ strtolower($kode) }}" style="width: {{ $persen }}%"></span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
function riwayatApp() {
    const data = @js($riwayat);

    return {
        data,
        filter: 'ALL',
        q: '',
        get hasil() {
            const q = this.q.trim().toLowerCase();
            return this.data.filter((k) =>
                (this.filter === 'ALL' || k.layanan === this.filter) &&
                (q === '' || (k.cari || '').includes(q))
            );
        },
    };
}
</script>
@endpush
