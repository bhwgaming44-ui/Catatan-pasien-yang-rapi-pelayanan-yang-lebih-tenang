@extends('layouts.app')
@section('title', 'Data Pasien & Filter Realtime — SIP-Bidan Evi')
@section('header_title', 'Register & Filter Pasien')

@section('content')
<div x-data="pasienFilterApp()"
     x-init="init()"
     x-effect="document.body.style.overflow = (modalTambah || modalEdit || modalHapus) ? 'hidden' : ''"
     @keydown.escape.window="modalTambah = false; modalEdit = false; modalHapus = false">

    {{-- Hero register + navigasi periode (gaya dashboard) --}}
    <section class="hero hero--register scroll-reveal mb-5">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="min-w-0">
                <span class="hero-eyebrow">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#8dd3bd]"></span>
                    Register Pasien
                </span>
                <h2 x-text="periodeAktif() ? periodeLabel() : 'Semua Periode'">Semua Periode</h2>
                <p class="lead">
                    <span x-text="periodeAktif() ? 'Menampilkan kunjungan pada periode ini.' : 'Menampilkan seluruh kunjungan yang tercatat.'"></span>
                    <span class="font-mono text-white/60 whitespace-nowrap">· <span x-text="totalData"></span> data</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <div class="hero-nav">
                    <button type="button" @click="shiftPeriode(-1)" class="hero-nav__btn"
                            aria-label="Periode sebelumnya" title="Periode sebelumnya">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    <div class="hero-nav__label">
                        <span class="hero-nav__eyebrow"
                              x-text="filters.bulan ? 'Bulan aktif' : (filters.tahun ? 'Tahun aktif' : 'Navigasi periode')"></span>
                        <span class="hero-nav__value" x-text="periodeLabel()">Semua Periode</span>
                    </div>

                    <button type="button" @click="shiftPeriode(1)" class="hero-nav__btn"
                            aria-label="Periode berikutnya" title="Periode berikutnya">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>

                <button type="button" @click="kePeriodeSekarang()" class="btn btn-outline btn-sm"
                        title="Lompat ke bulan berjalan">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Bulan ini
                </button>

                <button type="button" @click="resetPeriode()" x-show="periodeAktif()" x-cloak
                        class="btn btn-outline btn-sm" title="Tampilkan semua periode">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18l-7 8v6l-4 2v-8L3 5z"/></svg>
                    Semua
                </button>

                <a :href="rekapUrl()" class="btn btn-outline btn-sm" title="Buka Rekap Tahunan">
                    Rekap tahunan
                </a>
            </div>
        </div>
    </section>

    {{-- Panel Filter --}}
    <div class="card scroll-reveal mb-5">
        <div class="card__head flex-wrap">
            <div class="flex items-center gap-2.5">
                <span class="icon-tile">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18M6 12h12M10 19h4"/></svg>
                </span>
                <div>
                    <h2 class="section-title text-[1.12rem]">Pencarian &amp; Filter</h2>
                    <p class="flex items-center gap-1.5 text-[.66rem] text-stone-500">
                        <span class="h-1.5 w-1.5 rounded-full transition-colors" :class="loading ? 'bg-clay animate-ping' : 'bg-emerald-500'"></span>
                        <span x-text="loading ? 'Memuat data...' : 'Hasil tampil otomatis saat mengetik'">Hasil tampil otomatis saat mengetik</span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="resetFilters()" x-show="hasFilters()" x-cloak
                        class="btn btn-ghost btn-sm" title="Hapus semua filter">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v6h6M20 20v-6h-6M4 10a8 8 0 0114-3M20 14a8 8 0 01-14 3"/></svg>
                    Reset
                </button>
                <a :href="exportUrl()" class="btn btn-outline btn-sm">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                    <span class="hidden sm:inline">Ekspor Excel (.xlsx)</span>
                    <span class="sm:hidden">Ekspor</span>
                </a>
                <button type="button" @click="modalTambah = true" class="btn btn-primary btn-sm">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tambah Pasien
                </button>
            </div>
        </div>

        <div class="card__body">
            {{-- Chips layanan --}}
            <div class="mb-4 flex flex-wrap items-center gap-2">
                @php
                    $layananChips = [
                        '' => 'Semua Layanan',
                        'UMUM' => 'Umum / Berobat',
                        'ANC' => 'ANC (Ibu Hamil)',
                        'KB' => 'KB',
                        'IMUNISASI' => 'Imunisasi / Bayi',
                    ];
                @endphp
                @foreach($layananChips as $val => $label)
                    <button type="button"
                        @click="filters.jenis_layanan = '{{ $val }}'; fetchData()"
                        :class="filters.jenis_layanan === '{{ $val }}' ? 'is-active' : ''"
                        class="chip">
                        @if($val === '')
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        @endif
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            {{-- Input filter --}}
            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 xl:grid-cols-12">
                <div class="sm:col-span-2 xl:col-span-4">
                    <div class="input-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                        <input type="text" x-model="filters.nama" @input.debounce.200ms="fetchData()"
                               placeholder="Cari nama pasien..." autocomplete="off"
                               class="input pr-9">
                        <button type="button" x-show="filters.nama" x-cloak @click="filters.nama = ''; fetchData()"
                                class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md p-1 text-stone-400 hover:bg-stone-100 hover:text-stone-700"
                                aria-label="Hapus pencarian">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <div class="xl:col-span-2">
                    <input type="number" x-model="filters.usia" @input.debounce.250ms="fetchData()"
                           placeholder="Usia" title="Filter usia (tahun)"
                           class="input">
                </div>

                <div class="xl:col-span-2">
                    <input type="text" x-model="filters.alamat" @input.debounce.250ms="fetchData()"
                           placeholder="Alamat / wilayah..." autocomplete="off"
                           class="input">
                </div>

                <div class="xl:col-span-2">
                    <select x-model="filters.bulan" @change="fetchData()" class="select" aria-label="Filter bulan">
                        <option value="">Semua Bulan</option>
                        @for($b = 1; $b <= 12; $b++)
                            <option value="{{ $b }}">{{ \Carbon\Carbon::create()->month($b)->locale('id')->translatedFormat('F') }}</option>
                        @endfor
                    </select>
                </div>

                <div class="xl:col-span-2">
                    <select x-model="filters.tahun" @change="fetchData()" class="select" aria-label="Filter tahun">
                        <option value="">Semua Tahun</option>
                        @foreach($tahunList as $t)
                            <option value="{{ $t }}">{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div x-show="loading" x-cloak class="loading-bar mt-4 rounded-full"></div>
        </div>
    </div>

    {{-- Tabel --}}
    <div id="table-container" class="transition-opacity duration-200" :class="loading ? 'opacity-55' : 'opacity-100'">
        @include('kunjungan._table', ['kunjungan' => $kunjungan])
    </div>

    {{-- Modal Tambah --}}
    <div x-show="modalTambah" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="modal-backdrop">

        <form action="{{ route('kunjungan.store') }}" method="POST"
              @click.outside="modalTambah = false"
              x-show="modalTambah"
              x-transition:enter="transition ease-[cubic-bezier(0.22,1,0.36,1)] duration-300"
              x-transition:enter-start="opacity-0 translate-y-6 scale-[0.98]"
              x-transition:enter-end="opacity-100 translate-y-0 scale-100"
              x-transition:leave="transition ease-in duration-150"
              x-transition:leave-start="opacity-100 translate-y-0 scale-100"
              x-transition:leave-end="opacity-0 translate-y-3 scale-[0.99]"
              class="modal-card">
            @csrf

            <div class="modal-head">
                <div class="flex items-center gap-3">
                    <span class="modal-icon">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    </span>
                    <div>
                        <h3 class="font-serif text-[1.35rem] leading-tight text-ink">Catat Kunjungan Pasien</h3>
                        <p class="text-[.68rem] text-stone-500">HPL/TP dihitung otomatis dari HPHT (Rumus Naegele).</p>
                    </div>
                </div>
                <button type="button" @click="modalTambah = false" class="icon-btn shrink-0" aria-label="Tutup">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="modal-body">
                <section class="form-section">
                    <div class="form-section__head">Identitas Pasien</div>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="field sm:col-span-2 picker" @click.outside="pasienOpen = false">
                            <label class="label" for="tambah-nama">Nama Lengkap <span class="text-clay">*</span></label>
                            <input type="hidden" name="pasien_id" :value="pasienSelected ? pasienSelected.id : ''">

                            <div class="picker__row">
                                <div class="relative flex-1 min-w-0">
                                    <input id="tambah-nama" type="text" name="nama_lengkap" required
                                           x-model="pasienQuery"
                                           @focus="pasienOpen = true"
                                           @input="onPasienInput()"
                                           @keydown.arrow-down.prevent="gerakPilihan(1)"
                                           @keydown.arrow-up.prevent="gerakPilihan(-1)"
                                           @keydown.enter="pasienOpen ? ($event.preventDefault(), pilihSorotan()) : null"
                                           @keydown.escape="pasienOpen = false"
                                           :readonly="!!pasienSelected"
                                           placeholder="Pilih nama pasien — atau ketik untuk mencari"
                                           class="input" autocomplete="off"
                                           role="combobox" aria-controls="daftar-pasien" :aria-expanded="pasienOpen">
                                    <button type="button" x-show="pasienQuery" x-cloak @click="resetPasien()"
                                            class="picker__clear" aria-label="Kosongkan pilihan nama">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                                <button type="button" @click="pasienBaruMode()" class="btn btn-soft shrink-0" title="Daftarkan pasien baru">
                                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/></svg>
                                    Baru
                                </button>
                            </div>

                            <div id="daftar-pasien" x-show="pasienOpen" x-cloak class="picker-panel" role="listbox">
                                <div class="picker-panel__head" x-text="pasienQuery ? 'Hasil pencarian' : 'Pasien terdaftar'"></div>

                                <template x-for="(p, i) in filteredPasien()" :key="p.id">
                                    <button type="button" class="picker-item" :class="i === pasienIndex ? 'is-active' : ''"
                                            @click="pilihPasien(p)" @mouseenter="pasienIndex = i" role="option">
                                        <span class="picker-item__avatar" x-text="inisial(p.nama_lengkap)"></span>
                                        <span class="picker-item__body">
                                            <span class="picker-item__name" x-text="p.nama_lengkap"></span>
                                            <span class="picker-item__meta" x-text="metaPasien(p)"></span>
                                        </span>
                                        <span class="picker-item__count" x-text="p.kunjungan_count + 'x'"></span>
                                    </button>
                                </template>

                                <div class="picker-empty" x-show="filteredPasien().length === 0">
                                    <p x-text="pasienQuery ? 'Nama itu belum terdaftar.' : 'Belum ada data pasien.'"></p>
                                    <button type="button" @click="pasienBaruMode()" class="mt-1.5 font-semibold text-pine hover:underline">
                                        Daftarkan sebagai pasien baru
                                    </button>
                                </div>

                                <button type="button" @click="pasienBaruMode()" class="picker-new">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/></svg>
                                    Pasien baru (belum pernah datang)
                                </button>
                            </div>

                            <p class="mt-1 text-[.64rem] leading-snug text-stone-500" x-show="!pasienSelected">
                                Pilih dari daftar supaya riwayat tidak tercampur. Nama dobel tetap tampil terpisah dan bisa dibedakan dari usia/alamat.
                            </p>

                            {{-- Pop-up animasi saat pasien dipilih --}}
                            <div x-show="pasienPop" x-cloak class="pasien-pop" role="status" aria-live="polite"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0">
                                <span class="pasien-pop__badge">
                                    <span x-text="pasienPopData ? inisial(pasienPopData.nama_lengkap) : '?'"></span>
                                    <span class="pasien-pop__check">
                                        <svg class="h-2.5 w-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block font-mono text-[.52rem] font-semibold uppercase tracking-[.16em] text-pine">Pasien terpilih</span>
                                    <span class="block truncate text-[.86rem] font-semibold text-ink" x-text="pasienPopData?.nama_lengkap"></span>
                                    <span class="block truncate text-[.66rem] text-stone-500" x-text="pasienPopData ? metaPasien(pasienPopData) : ''"></span>
                                </span>
                                <span class="shrink-0 rounded-full bg-pine-wash px-2 py-1 font-mono text-[.56rem] font-semibold text-pine"
                                      x-text="pasienPopData ? (pasienPopData.kunjungan_count || 0) + ' kunjungan' : ''"></span>
                            </div>
                        </div>
                        <div class="field">
                            <label class="label" for="tambah-usia">Usia</label>
                            <input id="tambah-usia" type="number" name="usia" min="0" max="120" placeholder="25" class="input">
                        </div>
                        <div class="field">
                            <label class="label" for="tambah-satuan">Satuan Usia</label>
                            <select id="tambah-satuan" name="satuan_usia" class="select">
                                <option value="tahun">Tahun</option>
                                <option value="bulan">Bulan</option>
                                <option value="hari">Hari</option>
                            </select>
                        </div>
                        <div class="field sm:col-span-2">
                            <label class="label" for="tambah-alamat">Alamat</label>
                            <input id="tambah-alamat" type="text" name="alamat" placeholder="Contoh: 15A Iringmulyo" class="input">
                        </div>
                        <div class="field sm:col-span-2">
                            <label class="label" for="tambah-ortu">Nama Suami / Orang Tua</label>
                            <input id="tambah-ortu" type="text" name="nama_suami_ortu" placeholder="Opsional — diisi untuk ANC atau anak" class="input">
                        </div>
                    </div>
                </section>

                <section class="form-section">
                    <div class="form-section__head">Detail Kunjungan</div>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="field">
                            <label class="label" for="tambah-tgl">Tanggal Kunjungan <span class="text-clay">*</span></label>
                            <input id="tambah-tgl" type="date" name="tgl_kunjungan" value="{{ \Carbon\Carbon::now('Asia/Jakarta')->format('Y-m-d') }}" required class="input">
                        </div>
                        <div class="field">
                            <label class="label" for="tambah-layanan">Jenis Layanan <span class="text-clay">*</span></label>
                            <select id="tambah-layanan" name="jenis_layanan" required class="select">
                                <option value="UMUM">Umum / Berobat</option>
                                <option value="ANC">ANC (Ibu Hamil)</option>
                                <option value="KB">KB</option>
                                <option value="IMUNISASI">Imunisasi / Bayi</option>
                            </select>
                        </div>
                        <div class="field sm:col-span-2">
                            <label class="label" for="tambah-keluhan">Keluhan</label>
                            <input id="tambah-keluhan" type="text" name="keluhan" placeholder="Demam, batuk pilek, kontrol kehamilan..." class="input">
                        </div>
                        <div class="field">
                            <label class="label" for="tambah-diagnosa">Diagnosa</label>
                            <input id="tambah-diagnosa" type="text" name="diagnosa" placeholder="G1P0A0 / ISPA / Akseptor KB" class="input">
                        </div>
                        <div class="field">
                            <label class="label" for="tambah-terapi">Terapi / Obat / Jenis KB</label>
                            <input id="tambah-terapi" type="text" name="terapi" placeholder="Paracetamol, Tylo, F3, Vitamin..." class="input">
                        </div>
                    </div>
                </section>

                <section class="form-section">
                    <div class="form-section__head">Klinis &amp; Jadwal Kontrol</div>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="field">
                            <label class="label" for="tambah-hpht">HPHT</label>
                            <input id="tambah-hpht" type="date" name="hpht" x-model="tambahHpht" class="input">
                            <div x-show="tambahHpht" x-cloak
                                 class="mt-1 flex items-center gap-1.5 rounded-lg border border-clay/20 bg-clay-wash px-2.5 py-1.5 text-[.68rem] font-medium text-clay-deep">
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2M3 12h2m14 0h2M5.6 5.6l1.4 1.4m10 10l1.4 1.4m0-12.8l-1.4 1.4m-10 10L5.6 18.4"/></svg>
                                <span>Perkiraan HPL/TP: <b x-text="calcHpl(tambahHpht)" class="font-mono"></b></span>
                            </div>
                        </div>
                        <div class="field">
                            <label class="label" for="tambah-ulang">Tanggal Kunjungan Ulang</label>
                            <input id="tambah-ulang" type="date" name="tgl_kunjungan_ulang" class="input">
                        </div>
                    </div>
                </section>
            </div>

            <div class="modal-foot">
                <button type="button" @click="modalTambah = false" class="btn btn-outline">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Simpan Data
                </button>
            </div>
        </form>
    </div>

    {{-- Modal Edit --}}
    <div x-show="modalEdit" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="modal-backdrop">

        <form :action="`/kunjungan/${editData.id}`" method="POST"
              @click.outside="modalEdit = false"
              x-show="modalEdit"
              x-transition:enter="transition ease-[cubic-bezier(0.22,1,0.36,1)] duration-300"
              x-transition:enter-start="opacity-0 translate-y-6 scale-[0.98]"
              x-transition:enter-end="opacity-100 translate-y-0 scale-100"
              x-transition:leave="transition ease-in duration-150"
              x-transition:leave-start="opacity-100 translate-y-0 scale-100"
              x-transition:leave-end="opacity-0 translate-y-3 scale-[0.99]"
              class="modal-card">
            @csrf
            @method('PUT')

            {{-- Nomor HP tidak lagi ditampilkan di UI; nilai lama tetap dipertahankan. --}}
            <input type="hidden" name="no_hp" x-model="editData.no_hp">

            <div class="modal-head">
                <div class="flex items-center gap-3">
                    <span class="modal-icon modal-icon--accent">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.4-9.4a2 2 0 012.8 2.8L11 17l-4 1 1-4 9.6-9.4z"/></svg>
                    </span>
                    <div>
                        <h3 class="font-serif text-[1.35rem] leading-tight text-ink">Ubah Data Pasien</h3>
                        <p class="text-[.68rem] text-stone-500">Perbaiki data identitas atau detail kunjungan.</p>
                    </div>
                </div>
                <button type="button" @click="modalEdit = false" class="icon-btn shrink-0" aria-label="Tutup">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="modal-body">
                <section class="form-section">
                    <div class="form-section__head">Identitas Pasien</div>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="field sm:col-span-2">
                            <label class="label">Nama Lengkap <span class="text-clay">*</span></label>
                            <input type="text" name="nama_lengkap" x-model="editData.nama_lengkap" required class="input">
                        </div>
                        <div class="field">
                            <label class="label">Usia</label>
                            <input type="number" name="usia" x-model="editData.usia" min="0" max="120" class="input">
                        </div>
                        <div class="field">
                            <label class="label">Satuan Usia</label>
                            <select name="satuan_usia" x-model="editData.satuan_usia" class="select">
                                <option value="tahun">Tahun</option>
                                <option value="bulan">Bulan</option>
                                <option value="hari">Hari</option>
                            </select>
                        </div>
                        <div class="field sm:col-span-2">
                            <label class="label">Alamat</label>
                            <input type="text" name="alamat" x-model="editData.alamat" class="input">
                        </div>
                        <div class="field sm:col-span-2">
                            <label class="label">Nama Suami / Orang Tua</label>
                            <input type="text" name="nama_suami_ortu" x-model="editData.nama_suami_ortu" class="input">
                        </div>
                    </div>
                </section>

                <section class="form-section">
                    <div class="form-section__head">Detail Kunjungan</div>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="field">
                            <label class="label">Tanggal Kunjungan <span class="text-clay">*</span></label>
                            <input type="date" name="tgl_kunjungan" x-model="editData.tgl_kunjungan" required class="input">
                        </div>
                        <div class="field">
                            <label class="label">Jenis Layanan <span class="text-clay">*</span></label>
                            <select name="jenis_layanan" x-model="editData.jenis_layanan" required class="select">
                                <option value="UMUM">Umum / Berobat</option>
                                <option value="ANC">ANC (Ibu Hamil)</option>
                                <option value="KB">KB</option>
                                <option value="IMUNISASI">Imunisasi / Bayi</option>
                            </select>
                        </div>
                        <div class="field sm:col-span-2">
                            <label class="label">Keluhan</label>
                            <input type="text" name="keluhan" x-model="editData.keluhan" class="input">
                        </div>
                        <div class="field">
                            <label class="label">Diagnosa</label>
                            <input type="text" name="diagnosa" x-model="editData.diagnosa" class="input">
                        </div>
                        <div class="field">
                            <label class="label">Terapi / Obat</label>
                            <input type="text" name="terapi" x-model="editData.terapi" class="input">
                        </div>
                    </div>
                </section>

                <section class="form-section">
                    <div class="form-section__head">Klinis &amp; Jadwal Kontrol</div>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="field">
                            <label class="label">HPHT</label>
                            <input type="date" name="hpht" x-model="editData.hpht" class="input">
                            <div x-show="editData.hpht" x-cloak
                                 class="mt-1 flex items-center gap-1.5 rounded-lg border border-clay/20 bg-clay-wash px-2.5 py-1.5 text-[.68rem] font-medium text-clay-deep">
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2M3 12h2m14 0h2M5.6 5.6l1.4 1.4m10 10l1.4 1.4m0-12.8l-1.4 1.4m-10 10L5.6 18.4"/></svg>
                                <span>Perkiraan HPL/TP: <b x-text="calcHpl(editData.hpht)" class="font-mono"></b></span>
                            </div>
                        </div>
                        <div class="field">
                            <label class="label">Tanggal Kunjungan Ulang</label>
                            <input type="date" name="tgl_kunjungan_ulang" x-model="editData.tgl_kunjungan_ulang" class="input">
                        </div>
                    </div>
                </section>
            </div>

            <div class="modal-foot">
                <button type="button" @click="modalEdit = false" class="btn btn-outline">Batal</button>
                <button type="submit" class="btn btn-accent">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- Form hapus tersembunyi (dipakai modal konfirmasi) --}}
    <form x-ref="hapusForm" :action="'{{ url('kunjungan') }}/' + hapusData.id" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    {{-- Modal konfirmasi hapus --}}
    <div x-show="modalHapus" x-cloak class="modal-backdrop" @click.self="modalHapus = false">
        <div x-show="modalHapus"
             x-transition:enter="transition ease-[cubic-bezier(0.22,1,0.36,1)] duration-300"
             x-transition:enter-start="opacity-0 translate-y-6 scale-[0.97]"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-3 scale-[0.98]"
             class="modal-card modal-card--sm">
            <div class="modal-body pt-7 text-center">
                <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-clay-wash text-clay-deep ring-1 ring-clay/15">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L2.8 17a2 2 0 001.7 3h15a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/>
                    </svg>
                </span>
                <h3 class="mt-3 font-serif text-[1.35rem] leading-tight text-ink">Hapus data kunjungan?</h3>
                <p class="mx-auto mt-1 max-w-[19rem] text-[.76rem] leading-relaxed text-stone-500">
                    Seluruh catatan kunjungan untuk
                    <b class="font-semibold text-ink" x-text="hapusData.nama"></b>
                    akan dihapus permanen dan tidak dapat dikembalikan.
                </p>
            </div>
            <div class="modal-foot justify-center">
                <button type="button" @click="modalHapus = false" class="btn btn-outline flex-1 sm:flex-none">Batal</button>
                <button type="button" @click="confirmDelete()" class="btn btn-danger flex-1 sm:flex-none" :disabled="hapusLoading">
                    <svg x-show="!hapusLoading" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.9 12.1a2 2 0 01-2 1.9H7.9a2 2 0 01-2-1.9L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10"/></svg>
                    <svg x-show="hapusLoading" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3"/><path class="opacity-90" fill="currentColor" d="M21 12a9 9 0 00-9-9v3a6 6 0 016 6h3z"/></svg>
                    <span x-text="hapusLoading ? 'Menghapus…' : 'Ya, hapus'"></span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const NAMA_BULAN = @js(collect(range(1, 12))->map(fn ($m) => \Carbon\Carbon::create()->month($m)->locale('id')->translatedFormat('F'))->values()->all());
const TAHUN_MIN = {{ $tahunList[0] }};
const TAHUN_MAX = {{ $tahunList[count($tahunList) - 1] }};

function pasienFilterApp() {
    return {
        modalTambah: {{ request('tambah') ? 'true' : 'false' }},
        modalEdit: false,
        modalHapus: false,
        hapusLoading: false,
        hapusData: { id: null, nama: '' },
        loading: false,
        totalData: {{ $kunjungan->total() }},
        tambahHpht: '',
        editData: {},
        pasienList: @js($pasienList),
        pasienPra: @js(request('pasien_id')),
        pasienQuery: '',
        pasienOpen: false,
        pasienSelected: null,
        pasienIndex: -1,
        pasienPop: false,
        pasienPopData: null,
        filters: {
            nama: @js(request('nama', '')),
            usia: @js(request('usia', '')),
            alamat: @js(request('alamat', '')),
            bulan: @js(request('bulan', '')),
            tahun: @js(request('tahun', '')),
            jenis_layanan: @js(request('jenis_layanan', '')),
        },
        init() {
            // Pagination tetap realtime tanpa reload halaman penuh.
            document.addEventListener('click', (e) => {
                const link = e.target.closest('#ajax-pagination a');
                if (link) {
                    e.preventDefault();
                    window.history.replaceState({}, '', link.href);
                    this.fetchUrl(link.href);
                }
            });
        },
        hasFilters() {
            return Object.values(this.filters).some((v) => v !== '' && v !== null);
        },
        buildParams() {
            const params = new URLSearchParams();
            Object.entries(this.filters).forEach(([k, v]) => {
                if (v !== '' && v !== null) params.set(k, v);
            });
            return params;
        },
        exportUrl() {
            const qs = this.buildParams().toString();
            return '{{ route("kunjungan.export") }}' + (qs ? '?' + qs : '');
        },
        async fetchData() {
            const qs = this.buildParams().toString();
            const pageUrl = '{{ route("kunjungan.index") }}' + (qs ? '?' + qs : '');
            window.history.replaceState({}, '', pageUrl);
            await this.fetchUrl(pageUrl);
        },
        async fetchUrl(url) {
            this.loading = true;
            try {
                const sep = url.includes('?') ? '&' : '?';
                const res = await fetch(url + sep + 'partial=1', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                document.getElementById('table-container').innerHTML = await res.text();
                const pill = document.querySelector('#table-container .pill-count');
                if (pill) {
                    const total = parseInt(pill.textContent.replace(/\D/g, ''), 10);
                    if (!isNaN(total)) this.totalData = total;
                }
                if (window.initScrollReveal) window.initScrollReveal();
            } finally {
                this.loading = false;
            }
        },
        resetFilters() {
            this.filters = { nama: '', usia: '', alamat: '', bulan: '', tahun: '', jenis_layanan: '' };
            this.fetchData();
        },
        /* ---------------------- Pemilih pasien (nama) ---------------------- */
        filteredPasien() {
            const q = this.pasienQuery.trim().toLowerCase();
            const list = this.pasienList || [];
            if (!q) return list.slice(0, 12);
            return list.filter((p) => {
                const hay = [p.nama_lengkap, p.alamat, p.no_hp, p.usia]
                    .filter((v) => v !== null && v !== undefined && v !== '')
                    .join(' ')
                    .toLowerCase();
                return hay.includes(q);
            }).slice(0, 12);
        },
        onPasienInput() {
            this.pasienOpen = true;
            this.pasienIndex = -1;
            if (this.pasienSelected && this.pasienQuery !== this.pasienSelected.nama_lengkap) {
                this.pasienSelected = null;
            }
        },
        gerakPilihan(step) {
            const list = this.filteredPasien();
            if (!list.length) return;
            this.pasienOpen = true;
            let next = this.pasienIndex + step;
            if (next < 0) next = list.length - 1;
            if (next >= list.length) next = 0;
            this.pasienIndex = next;
        },
        pilihSorotan() {
            const list = this.filteredPasien();
            const target = list[this.pasienIndex] || list[0];
            if (target) this.pilihPasien(target);
        },
        pilihPasien(p) {
            this.pasienSelected = p;
            this.pasienQuery = p.nama_lengkap;
            this.pasienOpen = false;
            this.pasienIndex = -1;

            const isi = (id, value) => {
                const el = document.getElementById(id);
                if (el) el.value = value === null || value === undefined ? '' : value;
            };
            isi('tambah-usia', p.usia);
            isi('tambah-satuan', p.satuan_usia || 'tahun');
            isi('tambah-alamat', p.alamat);
            isi('tambah-ortu', p.nama_suami_ortu);

            this.pasienPopData = p;
            this.pasienPop = true;
        },
        resetPasien() {
            this.pasienSelected = null;
            this.pasienQuery = '';
            this.pasienOpen = true;
            this.pasienIndex = -1;
            this.pasienPop = false;
            setTimeout(() => document.getElementById('tambah-nama')?.focus(), 30);
        },
        pasienBaruMode() {
            this.pasienSelected = null;
            this.pasienQuery = '';
            this.pasienOpen = false;
            this.pasienIndex = -1;
            this.pasienPop = false;
            ['tambah-usia', 'tambah-alamat', 'tambah-ortu'].forEach((id) => {
                const el = document.getElementById(id);
                if (el) el.value = '';
            });
            setTimeout(() => document.getElementById('tambah-nama')?.focus(), 30);
        },
        metaPasien(p) {
            const satuan = { tahun: 'th', bulan: 'bl', hari: 'hr' }[p.satuan_usia] || 'th';
            const usia = (p.usia === null || p.usia === undefined || p.usia === '')
                ? 'usia belum diisi'
                : p.usia + ' ' + satuan;
            return [usia, p.alamat || 'alamat belum diisi']
                .filter((v) => v !== null && v !== '')
                .join(' · ');
        },
        inisial(nama) {
            if (!nama) return '?';
            const bersih = nama.replace(/^(Ny|Nn|Tn|An|By|Sdr)\.?\s+/i, '').trim();
            return bersih.split(/\s+/).slice(0, 2).map((w) => w.charAt(0).toUpperCase()).join('');
        },
        periodeAktif() {
            return this.filters.bulan !== '' || this.filters.tahun !== '';
        },
        hanyaFilterPeriode() {
            const { nama, usia, alamat, jenis_layanan } = this.filters;
            return this.periodeAktif() && !nama && !usia && !alamat && !jenis_layanan;
        },
        periodeLabel() {
            if (this.filters.bulan !== '') {
                const b = parseInt(this.filters.bulan, 10);
                const t = this.filters.tahun || new Date().getFullYear();
                return (NAMA_BULAN[b - 1] || '') + ' ' + t;
            }
            if (this.filters.tahun !== '') return 'Tahun ' + this.filters.tahun;
            return 'Semua Periode';
        },
        periodeSekarang() {
            const now = new Date();
            return this.filters.bulan === String(now.getMonth() + 1)
                && this.filters.tahun === String(now.getFullYear());
        },
        kePeriodeSekarang() {
            const now = new Date();
            this.filters.bulan = String(now.getMonth() + 1);
            this.filters.tahun = String(now.getFullYear());
            this.fetchData();
        },
        shiftPeriode(arah) {
            const now = new Date();
            if (this.filters.bulan === '' && this.filters.tahun === '') {
                // Dari "Semua Periode": panah langsung membuka bulan berjalan (atau bulan sebelumnya).
                let b = now.getMonth() + 1;
                let t = now.getFullYear();
                if (arah < 0) {
                    b -= 1;
                    if (b < 1) { b = 12; t -= 1; }
                }
                this.filters.bulan = String(b);
                this.filters.tahun = String(t);
                this.fetchData();
                return;
            }
            if (this.filters.bulan !== '') {
                let b = parseInt(this.filters.bulan, 10) + arah;
                let t = parseInt(this.filters.tahun || now.getFullYear(), 10);
                if (b > 12) {
                    if (t >= TAHUN_MAX) return;
                    b = 1; t += 1;
                }
                if (b < 1) {
                    if (t <= TAHUN_MIN) return;
                    b = 12; t -= 1;
                }
                this.filters.bulan = String(b);
                this.filters.tahun = String(t);
            } else if (this.filters.tahun !== '') {
                const t = parseInt(this.filters.tahun, 10) + arah;
                if (t < TAHUN_MIN || t > TAHUN_MAX) return;
                this.filters.tahun = String(t);
            } else {
                return;
            }
            this.fetchData();
        },
        resetPeriode() {
            this.filters.bulan = '';
            this.filters.tahun = '';
            this.fetchData();
        },
        rekapUrl() {
            const base = '{{ route("rekap.tahun") }}';
            return this.filters.tahun ? base + '?tahun=' + encodeURIComponent(this.filters.tahun) : base;
        },
        openEditModal(data) {
            this.editData = { ...data };
            this.modalEdit = true;
        },
        askDelete(id, nama) {
            this.hapusData = { id: id, nama: nama || 'pasien ini' };
            this.modalHapus = true;
        },
        confirmDelete() {
            if (!this.hapusData.id || this.hapusLoading) return;
            this.hapusLoading = true;
            this.$refs.hapusForm.submit();
        },
        calcHpl(hphtStr) {
            if (!hphtStr) return '';
            const d = new Date(hphtStr + 'T00:00:00');
            if (isNaN(d)) return '';
            d.setDate(d.getDate() + 7);
            d.setMonth(d.getMonth() - 3);
            d.setFullYear(d.getFullYear() + 1);
            return d.toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' });
        }
    }
}
</script>
@endpush
