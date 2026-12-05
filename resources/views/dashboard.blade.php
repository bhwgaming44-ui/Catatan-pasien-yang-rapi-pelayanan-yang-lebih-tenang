@extends('layouts.app')
@section('title', 'Dashboard — SIP-Bidan Evi')
@section('header_title', 'Ringkasan Pelayanan')

@section('content')
<!-- KPI Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="scroll-reveal spring-select bg-white p-5 rounded-2xl border border-sand shadow-2xs">
        <p class="text-[11px] font-mono uppercase tracking-wider text-stone-500">Total Pasien</p>
        <p class="font-serif text-4xl text-stone-900 mt-1.5">{{ $totalPasien }}</p>
        <p class="text-xs text-stone-500 mt-1">Tercatat di sistem</p>
    </div>
    <div class="scroll-reveal spring-select bg-white p-5 rounded-2xl border border-sand shadow-2xs">
        <p class="text-[11px] font-mono uppercase tracking-wider text-stone-500">Bulan Berjalan</p>
        <p class="font-serif text-4xl text-pine mt-1.5">{{ $kunjunganBulanIni }}</p>
        <p class="text-xs text-stone-500 mt-1">{{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('F Y') }}</p>
    </div>
    <div class="scroll-reveal spring-select bg-white p-5 rounded-2xl border border-sand shadow-2xs">
        <p class="text-[11px] font-mono uppercase tracking-wider text-stone-500">Ibu Hamil (ANC)</p>
        <p class="font-serif text-4xl text-terracotta mt-1.5">{{ $totalAnc }}</p>
        <p class="text-xs text-stone-500 mt-1">Total pemeriksaan</p>
    </div>
    <a href="{{ route('kunjungan.ulang') }}" class="scroll-reveal spring-select block bg-white p-5 rounded-2xl border border-pine/30 shadow-2xs hover:border-pine">
        <p class="text-[11px] font-mono uppercase tracking-wider text-pine">Kunjungan Ulang (7 Hr)</p>
        <p class="font-serif text-4xl text-pine mt-1.5">{{ $kunjunganUlangCount }}</p>
        <p class="text-xs text-pine font-medium mt-1">Buka menu Kunjungan Ulang &rarr;</p>
    </a>
</div>

<!-- Kunjungan Terbaru (Bersih tanpa menumpuk jadwal kunjungan ulang) -->
<div class="scroll-reveal bg-white rounded-2xl border border-sand shadow-2xs overflow-hidden">
    <div class="px-5 py-4 border-b border-sand flex items-center justify-between bg-stone-50/50">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-pine" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <h2 class="font-semibold text-stone-800 text-sm">Kunjungan Pasien Terbaru</h2>
        </div>
        <a href="{{ route('kunjungan.index') }}" class="text-xs font-medium text-pine hover:underline">Lihat & Filter Semua &rarr;</a>
    </div>
    <div class="divide-y divide-sand/60">
        @foreach($kunjunganTerbaru as $item)
            <div class="scroll-reveal px-5 py-3.5 flex items-center justify-between text-sm hover:bg-linen/50 transition-colors">
                <div>
                    <p class="font-semibold text-stone-900">{{ $item->pasien->nama_lengkap }}</p>
                    <p class="text-xs text-stone-500">
                        <span class="font-medium text-pine">{{ $item->jenis_layanan }}</span> &middot;
                        {{ $item->keluhan ?? $item->diagnosa ?? '—' }}
                    </p>
                </div>
                <div class="text-right font-mono text-xs text-stone-500">
                    <p>{{ $item->tgl_kunjungan?->translatedFormat('l') }}</p>
                    <p>{{ $item->tgl_kunjungan?->format('d/m/Y') }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
