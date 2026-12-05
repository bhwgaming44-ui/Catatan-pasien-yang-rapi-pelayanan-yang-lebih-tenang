@extends('layouts.app')
@section('title', 'Jadwal Kunjungan Ulang — SIP-Bidan Evi')
@section('header_title', 'Jadwal Kunjungan Ulang')

@section('content')
@php
    $sekarang = \Carbon\Carbon::now('Asia/Jakarta')->startOfDay();
@endphp

<div class="card scroll-reveal mb-5">
    <div class="card__head flex-wrap gap-3">
        <div>
            <p class="font-mono text-[.62rem] uppercase tracking-[.14em] text-stone-400">Kalender Dunia Real-Time (WIB)</p>
            <h2 class="section-title text-[1.35rem] mt-0.5">{{ $sekarang->translatedFormat('l, d F Y') }}</h2>
        </div>
        <div class="flex flex-wrap gap-2 text-xs font-mono">
            <span class="badge bg-clay-wash text-clay border border-clay/20">Hari Ini: <b>{{ $counts['hari_ini'] }}</b></span>
            <span class="badge bg-pine-wash text-pine border border-pine/20">7 Hari Ke Depan: <b>{{ $counts['minggu_ini'] }}</b></span>
            <span class="badge bg-danger-wash text-danger border border-danger/20">Terlewat: <b>{{ $counts['terlewat'] }}</b></span>
        </div>
    </div>

    <div class="p-4 sm:p-5">
        <form method="GET" action="{{ route('kunjungan.ulang') }}" class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-2">
                @php
                    $statusTabs = [
                        'minggu_ini' => '7 Hari ke Depan',
                        'hari_ini'   => 'Hari Ini',
                        'bulan_ini'  => 'Bulan Ini',
                        'terlewat'   => 'Terlewat',
                        'semua'      => 'Semua Jadwal',
                    ];
                @endphp
                @foreach($statusTabs as $key => $label)
                    <a href="{{ route('kunjungan.ulang', array_merge(request()->except('status', 'page'), ['status' => $key])) }}"
                       class="chip {{ $status === $key ? 'is-active' : '' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="flex items-center gap-2 w-full sm:w-auto">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="text" name="nama" value="{{ request('nama') }}" placeholder="Cari nama pasien..." class="input sm:w-56">
                <button type="submit" class="btn btn-primary btn-sm">Cari</button>
            </div>
        </form>
    </div>
</div>

<div class="table-shell scroll-reveal">
    <div class="table-toolbar">
        <span class="pill-count">{{ $jadwal->total() }} jadwal</span>
        @if($jadwal->hasPages())
            <div>{{ $jadwal->links() }}</div>
        @endif
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Hari &amp; Tgl Kunjungan Ulang</th>
                    <th>Status</th>
                    <th>Nama Lengkap</th>
                    <th>Usia &amp; Alamat</th>
                    <th>Layanan &amp; Terapi</th>
                    <th>Kunjungan Terakhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwal as $row)
                    @php
                        $tglUlang = $row->tgl_kunjungan_ulang?->copy()->startOfDay();
                        $selisih = $tglUlang ? $sekarang->diffInDays($tglUlang, false) : null;
                    @endphp
                    <tr class="scroll-reveal">
                        <td class="whitespace-nowrap">
                            <p class="font-semibold text-ink">{{ $row->tgl_kunjungan_ulang?->translatedFormat('l') }}</p>
                            <p class="font-mono text-xs text-stone-500">{{ $row->tgl_kunjungan_ulang?->format('d/m/Y') }}</p>
                        </td>
                        <td class="whitespace-nowrap">
                            @if($selisih === 0)
                                <span class="badge bg-clay text-white">Hari Ini</span>
                            @elseif($selisih > 0 && $selisih <= 7)
                                <span class="badge bg-pine-wash text-pine border border-pine/20">{{ $selisih }} hari lagi</span>
                            @elseif($selisih > 7)
                                <span class="badge bg-stone-100 text-stone-600">{{ $selisih }} hari lagi</span>
                            @else
                                <span class="badge bg-danger-wash text-danger border border-danger/20">Terlewat {{ abs($selisih) }} hr</span>
                            @endif
                        </td>
                        <td>
                            <p class="font-semibold text-ink">{{ $row->pasien->nama_lengkap }}</p>
                            @if($row->pasien->no_hp)
                                <p class="text-[.68rem] font-mono text-stone-400">{{ $row->pasien->no_hp }}</p>
                            @endif
                        </td>
                        <td>
                            <p>{{ $row->pasien->usia ? $row->pasien->usia . ' ' . $row->pasien->satuan_usia : '—' }}</p>
                            <p class="text-xs text-stone-500">{{ $row->pasien->alamat ?? '—' }}</p>
                        </td>
                        <td>
                            <span class="badge bg-pine-wash text-pine mb-0.5">{{ $row->jenis_layanan }}</span>
                            <p class="text-xs text-stone-600">{{ $row->terapi ?? $row->diagnosa ?? '—' }}</p>
                        </td>
                        <td class="whitespace-nowrap font-mono text-xs text-stone-500">
                            {{ $row->tgl_kunjungan?->translatedFormat('l, d/m/Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-stone-500">
                            Tidak ada jadwal kunjungan ulang pada filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
