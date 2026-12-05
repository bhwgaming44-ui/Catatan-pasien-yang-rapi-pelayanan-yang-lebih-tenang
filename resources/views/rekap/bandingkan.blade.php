@extends('layouts.app')
@section('title', 'Bandingkan Bulan Antar Tahun — SIP-Bidan Evi')
@section('header_title', 'Bandingkan Bulan Antar Tahun')

@section('content')
    @php
        $countA = $dataA->count();
        $countB = $dataB->count();
        $delta = $countB - $countA;
        $deltaPct = $countA > 0 ? (int) round(abs($delta) / $countA * 100) : null;

        $namaBulan = fn (int $b) => \Carbon\Carbon::create()->month($b)->locale('id')->translatedFormat('F');

        $distribusiA = $dataA->groupBy('jenis_layanan')->map->count();
        $distribusiB = $dataB->groupBy('jenis_layanan')->map->count();
    @endphp

    {{-- Filter --}}
    <form method="GET" action="{{ route('rekap.bandingkan') }}" class="card scroll-reveal mb-5">
        <div class="card__head">
            <div class="flex items-center gap-2.5">
                <span class="icon-tile">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7"/></svg>
                </span>
                <div>
                    <h2 class="section-title text-[1.12rem]">Pilih Dua Periode</h2>
                    <p class="text-[.66rem] text-stone-500">Bandingkan bulan yang sama pada tahun berbeda, atau bebas sesuai kebutuhan.</p>
                </div>
            </div>
        </div>

        <div class="card__body">
            <div class="grid grid-cols-1 items-end gap-4 md:grid-cols-[1fr_auto_1fr]">
                <div class="rounded-xl border border-pine/15 bg-pine-wash/60 p-3">
                    <p class="eyebrow text-pine">Panel A</p>
                    <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2">
                        <div class="field">
                            <label class="label" for="bula-a">Bulan</label>
                            <select id="bula-a" name="bulan_a" class="select">
                                @for($b = 1; $b <= 12; $b++)
                                    <option value="{{ $b }}" {{ $bulanA == $b ? 'selected' : '' }}>{{ $namaBulan($b) }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="field">
                            <label class="label" for="tahun-a">Tahun</label>
                            <select id="tahun-a" name="tahun_a" class="select font-mono">
                                @foreach($tahunList as $t)
                                    <option value="{{ $t }}" {{ $tahunA == $t ? 'selected' : '' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="hidden md:grid place-items-center pb-1">
                    <span class="grid h-11 w-11 place-items-center rounded-full border border-sand bg-white font-mono text-[.62rem] font-bold text-stone-400 shadow-sm">VS</span>
                </div>

                <div class="rounded-xl border border-clay/15 bg-clay-wash/60 p-3">
                    <p class="eyebrow text-clay-deep">Panel B</p>
                    <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2">
                        <div class="field">
                            <label class="label" for="bulan-b">Bulan</label>
                            <select id="bulan-b" name="bulan_b" class="select">
                                @for($b = 1; $b <= 12; $b++)
                                    <option value="{{ $b }}" {{ $bulanB == $b ? 'selected' : '' }}>{{ $namaBulan($b) }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="field">
                            <label class="label" for="tahun-b">Tahun</label>
                            <select id="tahun-b" name="tahun_b" class="select font-mono">
                                @foreach($tahunList as $t)
                                    <option value="{{ $t }}" {{ $tahunB == $t ? 'selected' : '' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                <p class="text-[.68rem] text-stone-500">Data diambil langsung dari register kunjungan yang tersimpan.</p>
                <button type="submit" class="btn btn-primary">
                    <svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7"/></svg>
                    Bandingkan Sekarang
                </button>
            </div>
        </div>
    </form>

    {{-- Ringkasan perbandingan --}}
    <div class="card scroll-reveal mb-5 grid grid-cols-1 divide-y divide-sand/70 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
        <div class="px-4 py-3.5">
            <p class="eyebrow">Periode A</p>
            <div class="mt-1 flex items-baseline gap-2">
                <span class="font-serif text-[1.75rem] leading-none text-pine">{{ $countA }}</span>
                <span class="text-[.7rem] text-stone-500">{{ $namaBulan($bulanA) }} {{ $tahunA }}</span>
            </div>
        </div>
        <div class="px-4 py-3.5">
            <p class="eyebrow">Selisih</p>
            <div class="mt-1 flex items-baseline gap-2">
                <span class="font-serif text-[1.75rem] leading-none {{ $delta > 0 ? 'text-emerald-700' : ($delta < 0 ? 'text-clay' : 'text-stone-500') }}">
                    {{ $delta > 0 ? '+' : '' }}{{ $delta }}
                </span>
                <span class="text-[.7rem] text-stone-500">
                    @if($deltaPct === null)
                        —
                    @else
                        {{ $deltaPct }}% {{ $delta >= 0 ? 'lebih banyak' : 'lebih sedikit' }}
                    @endif
                </span>
            </div>
        </div>
        <div class="px-4 py-3.5">
            <p class="eyebrow">Periode B</p>
            <div class="mt-1 flex items-baseline gap-2">
                <span class="font-serif text-[1.75rem] leading-none text-clay">{{ $countB }}</span>
                <span class="text-[.7rem] text-stone-500">{{ $namaBulan($bulanB) }} {{ $tahunB }}</span>
            </div>
        </div>
    </div>

    {{-- Panel data --}}
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        @foreach([
            ['data' => $dataA, 'distribusi' => $distribusiA, 'bulan' => $bulanA, 'tahun' => $tahunA, 'label' => 'Periode A', 'tone' => 'pine', 'count' => $countA],
            ['data' => $dataB, 'distribusi' => $distribusiB, 'bulan' => $bulanB, 'tahun' => $tahunB, 'label' => 'Periode B', 'tone' => 'clay', 'count' => $countB],
        ] as $panel)
            <div class="card card--flush scroll-reveal">
                <div class="flex items-center justify-between gap-3 border-b border-sand/70 px-4 py-3.5 {{ $panel['tone'] === 'pine' ? 'bg-pine-wash/40' : 'bg-clay-wash/40' }}">
                    <div>
                        <span class="eyebrow">{{ $panel['label'] }}</span>
                        <h3 class="font-serif text-[1.4rem] leading-tight {{ $panel['tone'] === 'pine' ? 'text-pine' : 'text-clay' }}">
                            {{ $namaBulan($panel['bulan']) }} {{ $panel['tahun'] }}
                        </h3>
                    </div>
                    <span class="badge {{ $panel['tone'] === 'pine' ? 'badge-umum' : 'badge-anc' }}">{{ $panel['count'] }} pasien</span>
                </div>

                @if($panel['count'] > 0)
                    <div class="flex flex-wrap items-center gap-1.5 border-b border-sand/60 bg-linen/40 px-4 py-2">
                        @foreach(['ANC', 'KB', 'UMUM', 'IMUNISASI'] as $kode)
                            <span class="badge badge-{{ strtolower($kode) }}">{{ $kode }} {{ $panel['distribusi'][$kode] ?? 0 }}</span>
                        @endforeach
                    </div>
                @endif

                <div class="list max-h-[60vh] overflow-y-auto">
                    @forelse($panel['data'] as $item)
                        @php
                            $nama = $item->pasien->nama_lengkap ?? 'Pasien';
                            $inisial = strtoupper(substr(preg_replace('/^(Ny\.|Nn\.|Tn\.|An\.|By\.)\s*/i', '', $nama), 0, 2) ?: substr($nama, 0, 2));
                        @endphp
                        <a href="{{ route('pasien.show', $item->pasien_id) }}" class="list__row">
                            <div class="flex min-w-0 items-center gap-2.5">
                                <div class="avatar avatar--sm">{{ $inisial }}</div>
                                <div class="min-w-0">
                                    <p class="list__title truncate">{{ $nama }}</p>
                                    <p class="list__sub truncate">{{ $item->keluhan ?? $item->diagnosa ?? 'Tanpa keluhan tercatat' }}</p>
                                </div>
                            </div>
                            <div class="flex shrink-0 flex-col items-end gap-1">
                                <span class="badge badge-{{ strtolower($item->jenis_layanan) }}">{{ $item->jenis_layanan }}</span>
                                <span class="font-mono text-[.6rem] text-stone-400">{{ $item->tgl_kunjungan?->format('d/m/Y') }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="empty-state">
                            <span class="empty-state__icon">
                                <svg fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </span>
                            <p class="text-[.82rem] font-semibold text-stone-700">Belum ada data periode ini</p>
                            <p class="max-w-[18rem] text-[.7rem] text-stone-500">Coba pilih bulan atau tahun lain pada panel filter di atas.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
@endsection
