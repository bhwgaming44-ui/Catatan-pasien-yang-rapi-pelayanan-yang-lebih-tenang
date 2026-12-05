@extends('layouts.app')
@section('title', 'Rekap Tahun 2026–2050 — SIP-Bidan Evi')
@section('header_title', 'Rekap Tahun 2026–2050')

@section('content')
    @php
        $totalTahun = array_sum(array_column($rekapBulan, 'total'));
        $bulanTeraktif = collect($rekapBulan)->sortByDesc('total')->keys()->first();
        $totalTeraktif = $rekapBulan[$bulanTeraktif]['total'] ?? 0;
        $rataBulanan = round($totalTahun / 12, 1);
        $minTahun = 2026;
        $maxTahun = 2050;
    @endphp

    {{-- Header & pemilih tahun --}}
    <div class="card scroll-reveal mb-5 overflow-hidden">
        <div class="card__body flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <span class="eyebrow">Matriks 12 Bulan</span>
                <h2 class="section-title mt-1 text-[1.5rem]">Rekap Kunjungan {{ $tahun }}</h2>
                <p class="mt-1 max-w-xl text-[.76rem] leading-relaxed text-stone-500">
                    Pilih tahun 2026–2050, lalu klik salah satu bulan untuk membuka register pasien pada periode tersebut.
                </p>
            </div>

            <form method="GET" action="{{ route('rekap.tahun') }}" class="flex flex-wrap items-end gap-2">
                <div class="field">
                    <label class="label" for="tahun-pilih">Tahun Rekap</label>
                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('rekap.tahun', ['tahun' => max($minTahun, $tahun - 1)]) }}"
                           class="btn btn-outline btn-icon {{ $tahun <= $minTahun ? 'pointer-events-none opacity-40' : '' }}"
                           aria-label="Tahun sebelumnya">&larr;</a>
                        <select id="tahun-pilih" name="tahun" onchange="this.form.submit()"
                                class="select w-[7.5rem] font-mono text-[.85rem] font-semibold text-pine">
                            @foreach($tahunList as $t)
                                <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                        <a href="{{ route('rekap.tahun', ['tahun' => min($maxTahun, $tahun + 1)]) }}"
                           class="btn btn-outline btn-icon {{ $tahun >= $maxTahun ? 'pointer-events-none opacity-40' : '' }}"
                           aria-label="Tahun berikutnya">&rarr;</a>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Tampilkan</button>
            </form>
        </div>

        <div class="grid grid-cols-3 divide-x divide-sand/70 border-t border-sand/70 bg-linen/40">
            <div class="px-4 py-3">
                <p class="eyebrow">Total Kunjungan</p>
                <p class="mt-1 font-serif text-[1.5rem] leading-none text-ink">{{ $totalTahun }}</p>
            </div>
            <div class="px-4 py-3">
                <p class="eyebrow">Bulan Teraktif</p>
                <p class="mt-1 truncate font-serif text-[1.5rem] leading-none text-clay">
                    {{ $totalTeraktif > 0 ? \Carbon\Carbon::create()->month($bulanTeraktif)->locale('id')->translatedFormat('F') : '—' }}
                </p>
            </div>
            <div class="px-4 py-3">
                <p class="eyebrow">Rata-rata / Bulan</p>
                <p class="mt-1 font-serif text-[1.5rem] leading-none text-pine">{{ str_replace('.', ',', (string) $rataBulanan) }}</p>
            </div>
        </div>
    </div>

    {{-- Grid bulan --}}
    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @for($b = 1; $b <= 12; $b++)
            @php
                $namaBulan = \Carbon\Carbon::create()->month($b)->locale('id')->translatedFormat('F');
                $stat = $rekapBulan[$b];
                $pct = $totalTahun > 0 ? (int) round($stat['total'] / $totalTahun * 100) : 0;
                $aktif = $stat['total'] > 0;
            @endphp

            <a href="{{ route('kunjungan.index', ['bulan' => $b, 'tahun' => $tahun]) }}"
               class="card lift scroll-reveal group relative block overflow-hidden p-4 {{ $aktif ? '' : 'opacity-85' }}">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="eyebrow">Bulan {{ str_pad($b, 2, '0', STR_PAD_LEFT) }}</span>
                        <p class="mt-0.5 truncate font-serif text-[1.35rem] leading-tight text-ink">{{ $namaBulan }}</p>
                    </div>

                    <div class="relative grid h-12 w-12 shrink-0 place-items-center rounded-full"
                         @if($aktif)
                             style="background: conic-gradient(#0e4b42 {{ $pct }}%, #efece2 0)"
                         @else
                             style="background: #f1eee6"
                         @endif>
                        <span class="grid h-9 w-9 place-items-center rounded-full bg-paper font-mono text-[.64rem] font-semibold {{ $aktif ? 'text-pine' : 'text-stone-400' }}">
                            {{ $stat['total'] }}
                        </span>
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap items-center gap-1.5">
                    <span class="badge badge-anc">ANC {{ $stat['anc'] }}</span>
                    <span class="badge badge-kb">KB {{ $stat['kb'] }}</span>
                    <span class="badge badge-umum">Umum {{ $stat['umum'] }}</span>
                </div>

                <div class="mt-3 flex items-center justify-between border-t border-sand/60 pt-2.5">
                    <span class="text-[.68rem] text-stone-500">
                        {{ $aktif ? $stat['total'] . ' kunjungan' : 'Belum ada data' }}
                    </span>
                    <span class="flex items-center gap-1 text-[.68rem] font-semibold text-pine transition-transform duration-300 group-hover:translate-x-1">
                        Buka <span aria-hidden="true">&rarr;</span>
                    </span>
                </div>

                @if($totalTeraktif > 0 && $stat['total'] === $totalTeraktif)
                    <span class="absolute right-3 top-3 -z-0 h-1.5 w-1.5 rounded-full bg-clay shadow-[0_0_0_3px_rgba(184,82,52,.16)]" title="Bulan teraktif"></span>
                @endif
            </a>
        @endfor
    </div>
@endsection
