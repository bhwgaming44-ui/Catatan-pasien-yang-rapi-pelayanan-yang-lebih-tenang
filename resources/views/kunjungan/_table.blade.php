<div class="table-shell">
    <div class="table-toolbar">
        <div class="flex flex-wrap items-center gap-2">
            <span class="pill-count">
                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                {{ $kunjungan->total() }} data
            </span>
            <p class="text-[.7rem] text-stone-500">
                Menampilkan <b class="font-mono text-stone-800">{{ $kunjungan->count() }}</b> baris
                &middot; halaman <b class="font-mono text-stone-800">{{ $kunjungan->currentPage() }}</b> dari
                <b class="font-mono text-stone-800">{{ $kunjungan->lastPage() }}</b>
            </p>
        </div>
        <div class="flex flex-wrap items-center justify-end gap-2">
            <p class="hidden items-center gap-1 text-[.65rem] text-stone-400 xl:flex">
                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7l-4 5 4 5m8-10l4 5-4 5"/></svg>
                Geser tabel untuk melihat kolom lain
            </p>

            {{-- Navigasi halaman di atas tabel --}}
            @if($kunjungan->hasPages())
                <div id="ajax-pagination">
                    {{ $kunjungan->links() }}
                </div>
            @endif
        </div>
    </div>

    <div class="table-scroll hidden md:block">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tgl Kunjungan</th>
                    <th>Nama Lengkap</th>
                    <th>Usia</th>
                    <th>Alamat</th>
                    <th>Layanan</th>
                    <th>Keluhan / Diagnosa</th>
                    <th>Terapi</th>
                    <th>HPHT / HPL</th>
                    <th>Kunj. Ulang</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kunjungan as $row)
                    @php
                        $nama = $row->pasien->nama_lengkap ?? 'Pasien';
                        $inisial = strtoupper(substr(preg_replace('/^(Ny\.|Nn\.|Tn\.|An\.|By\.)\s*/i', '', $nama), 0, 2) ?: substr($nama, 0, 2));
                        $badge = 'badge-' . strtolower($row->jenis_layanan);
                    @endphp
                    <tr>
                        <td class="whitespace-nowrap">
                            <span class="block font-mono text-[.72rem] font-semibold text-stone-800">{{ $row->tgl_kunjungan?->format('d/m/Y') }}</span>
                            <span class="block text-[.64rem] text-stone-400">{{ $row->tgl_kunjungan?->locale('id')->translatedFormat('l') }}</span>
                        </td>

                        <td>
                            <div class="flex items-center gap-2.5">
                                <div class="avatar">{{ $inisial }}</div>
                                <div class="min-w-0">
                                    <a href="{{ route('pasien.show', $row->pasien_id) }}"
                                       class="cell-strong patient-link block truncate"
                                       title="Lihat data lengkap {{ $nama }}">{{ $nama }}</a>
                                    @if($row->pasien->nama_suami_ortu)
                                        <p class="cell-sub truncate">{{ $row->pasien->nama_suami_ortu }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <td class="whitespace-nowrap font-mono text-[.72rem]">
                            {{ $row->pasien->usia ? $row->pasien->usia . ' ' . $row->pasien->satuan_usia : '—' }}
                        </td>

                        <td class="max-w-[11rem] text-[.78rem]">
                            <span class="line-clamp-2">{{ $row->pasien->alamat ?? '—' }}</span>
                        </td>

                        <td class="whitespace-nowrap">
                            <span class="badge {{ $badge }}">{{ $row->jenis_layanan }}</span>
                        </td>

                        <td class="max-w-[13rem]">
                            <p class="text-[.78rem] text-stone-800 line-clamp-2">{{ $row->keluhan ?? '—' }}</p>
                            @if($row->diagnosa)
                                <p class="cell-sub mt-0.5 line-clamp-1">Dx: {{ $row->diagnosa }}</p>
                            @endif
                        </td>

                        <td class="max-w-[11rem] text-[.78rem]">
                            <span class="line-clamp-2">{{ $row->terapi ?? '—' }}</span>
                        </td>

                        <td class="whitespace-nowrap">
                            @if($row->hpht)
                                <p class="font-mono text-[.66rem] text-stone-500">HPHT {{ $row->hpht->format('d/m/Y') }}</p>
                                <span class="mt-0.5 inline-flex items-center gap-1 rounded-md bg-clay-wash px-1.5 py-0.5 font-mono text-[.66rem] font-semibold text-clay-deep">
                                    <svg class="h-2.5 w-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $row->hpl_tp?->format('d/m/Y') }}
                                </span>
                            @else
                                <span class="text-stone-300">—</span>
                            @endif
                        </td>

                        <td class="whitespace-nowrap">
                            @if($row->tgl_kunjungan_ulang)
                                <span class="badge {{ $row->tgl_kunjungan_ulang->isToday() ? 'badge-anc' : 'badge-soft' }}">
                                    {{ $row->tgl_kunjungan_ulang->isToday() ? 'Hari ini' : $row->tgl_kunjungan_ulang->format('d/m/Y') }}
                                </span>
                            @else
                                <span class="text-stone-300">—</span>
                            @endif
                        </td>

                        <td class="whitespace-nowrap">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('pasien.show', $row->pasien_id) }}"
                                   class="btn btn-soft btn-icon" title="Lihat data lengkap pasien"
                                   aria-label="Lihat data lengkap {{ $nama }}">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/></svg>
                                </a>

                                <button type="button"
                                    data-pasien="{{ json_encode([
                                        'id' => $row->id,
                                        'nama_lengkap' => $row->pasien->nama_lengkap,
                                        'usia' => $row->pasien->usia,
                                        'satuan_usia' => $row->pasien->satuan_usia,
                                        'alamat' => $row->pasien->alamat,
                                        'nama_suami_ortu' => $row->pasien->nama_suami_ortu,
                                        'no_hp' => $row->pasien->no_hp ?? '',
                                        'tgl_kunjungan' => $row->tgl_kunjungan?->format('Y-m-d'),
                                        'jenis_layanan' => $row->jenis_layanan,
                                        'keluhan' => $row->keluhan,
                                        'diagnosa' => $row->diagnosa,
                                        'terapi' => $row->terapi,
                                        'hpht' => $row->hpht?->format('Y-m-d'),
                                        'tgl_kunjungan_ulang' => $row->tgl_kunjungan_ulang?->format('Y-m-d'),
                                        'catatan_klinis' => $row->catatan_klinis,
                                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) }}"
                                    @click="openEditModal(JSON.parse($el.dataset.pasien))"
                                    class="btn btn-outline btn-icon" title="Ubah data pasien" aria-label="Ubah data {{ $nama }}">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.4-9.4a2 2 0 012.8 2.8L11 17l-4 1 1-4 9.6-9.4z"/></svg>
                                </button>

                                <button type="button"
                                    data-id="{{ $row->id }}" data-nama="{{ $nama }}"
                                    @click="askDelete(Number($el.dataset.id), $el.dataset.nama)"
                                    class="btn btn-danger btn-icon" title="Hapus data" aria-label="Hapus data {{ $nama }}">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.9 12.1a2 2 0 01-2 1.9H7.9a2 2 0 01-2-1.9L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10">
                            <div class="empty-state">
                                <span class="empty-state__icon">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                                </span>
                                <p class="text-[.86rem] font-semibold text-stone-800" x-text="hanyaFilterPeriode() ? 'Belum ada kunjungan pada periode ini' : 'Tidak ada data yang cocok'">Tidak ada data yang cocok</p>
                                <p class="max-w-[22rem] text-[.72rem] text-stone-500" x-show="hanyaFilterPeriode()">Belum ada kunjungan pada periode ini. Gunakan tombol panah di atas untuk pindah bulan.</p>
                <p class="max-w-[22rem] text-[.72rem] text-stone-500" x-show="!hanyaFilterPeriode()">Coba ubah kata kunci nama, usia, atau alamat — atau tampilkan kembali semua data.</p>
                                <button type="button" @click="resetFilters()" class="btn btn-soft btn-sm mt-1">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v6h6M20 20v-6h-6M4 10a8 8 0 0114-3M20 14a8 8 0 01-14 3"/></svg>
                                    Tampilkan semua data
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Tampilan kartu untuk layar kecil --}}
    <div class="p-3 md:hidden">
        @forelse($kunjungan as $row)
            @php
                $nama = $row->pasien->nama_lengkap ?? 'Pasien';
                $inisial = strtoupper(substr(preg_replace('/^(Ny\.|Nn\.|Tn\.|An\.|By\.)\s*/i', '', $nama), 0, 2) ?: substr($nama, 0, 2));
                $badge = 'badge-' . strtolower($row->jenis_layanan);
            @endphp
            <article class="m-card">
                <div class="m-card__top">
                    <div class="flex min-w-0 items-center gap-2.5">
                        <div class="avatar">{{ $inisial }}</div>
                        <div class="min-w-0">
                            <a href="{{ route('pasien.show', $row->pasien_id) }}"
                               class="cell-strong patient-link block truncate"
                               title="Lihat data lengkap {{ $nama }}">{{ $nama }}</a>
                            <p class="cell-sub truncate">
                                {{ $row->tgl_kunjungan?->format('d/m/Y') }}
                                &middot; {{ $row->tgl_kunjungan?->locale('id')->translatedFormat('l') }}
                            </p>
                        </div>
                    </div>
                    <span class="badge {{ $badge }} shrink-0">{{ $row->jenis_layanan }}</span>
                </div>

                <dl class="m-card__grid">
                    @if($row->pasien->usia)
                        <div>
                            <dt>Usia</dt>
                            <dd>{{ $row->pasien->usia }} {{ $row->pasien->satuan_usia }}</dd>
                        </div>
                    @endif
                    @if($row->tgl_kunjungan_ulang)
                        <div>
                            <dt>Kunjungan Ulang</dt>
                            <dd>{{ $row->tgl_kunjungan_ulang->isToday() ? 'Hari ini' : $row->tgl_kunjungan_ulang->format('d/m/Y') }}</dd>
                        </div>
                    @endif
                    @if($row->pasien->alamat)
                        <div class="col-span-2">
                            <dt>Alamat</dt>
                            <dd>{{ $row->pasien->alamat }}</dd>
                        </div>
                    @endif
                    <div class="col-span-2">
                        <dt>Keluhan / Diagnosa</dt>
                        <dd>
                            {{ $row->keluhan ?? '—' }}
                            @if($row->diagnosa)
                                <span class="block text-[.7rem] text-stone-500">Dx: {{ $row->diagnosa }}</span>
                            @endif
                        </dd>
                    </div>
                    @if($row->hpht)
                        <div class="col-span-2">
                            <dt>HPHT &rarr; HPL/TP</dt>
                            <dd class="font-mono text-[.72rem]">
                                {{ $row->hpht->format('d/m/Y') }}
                                <span class="mx-1 text-stone-400">&rarr;</span>
                                <b class="font-semibold text-clay-deep">{{ $row->hpl_tp?->format('d/m/Y') }}</b>
                            </dd>
                        </div>
                    @endif
                </dl>

                <div class="m-card__foot">
                    <span class="cell-sub min-w-0 truncate">
                        @if($row->terapi) Terapi: {{ $row->terapi }} @endif
                    </span>
                    <div class="flex shrink-0 items-center gap-1.5">
                        <a href="{{ route('pasien.show', $row->pasien_id) }}"
                           class="btn btn-soft btn-sm" aria-label="Lihat data lengkap {{ $nama }}">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            Detail
                        </a>
                        <button type="button"
                            data-pasien="{{ json_encode([
                                'id' => $row->id,
                                'nama_lengkap' => $row->pasien->nama_lengkap,
                                'usia' => $row->pasien->usia,
                                'satuan_usia' => $row->pasien->satuan_usia,
                                'alamat' => $row->pasien->alamat,
                                'nama_suami_ortu' => $row->pasien->nama_suami_ortu,
                                'no_hp' => $row->pasien->no_hp ?? '',
                                'tgl_kunjungan' => $row->tgl_kunjungan?->format('Y-m-d'),
                                'jenis_layanan' => $row->jenis_layanan,
                                'keluhan' => $row->keluhan,
                                'diagnosa' => $row->diagnosa,
                                'terapi' => $row->terapi,
                                'hpht' => $row->hpht?->format('Y-m-d'),
                                'tgl_kunjungan_ulang' => $row->tgl_kunjungan_ulang?->format('Y-m-d'),
                                'catatan_klinis' => $row->catatan_klinis,
                            ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) }}"
                            @click="openEditModal(JSON.parse($el.dataset.pasien))"
                            class="btn btn-outline btn-sm">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.4-9.4a2 2 0 012.8 2.8L11 17l-4 1 1-4 9.6-9.4z"/></svg>
                            Ubah
                        </button>
                        <button type="button"
                            data-id="{{ $row->id }}" data-nama="{{ $nama }}"
                            @click="askDelete(Number($el.dataset.id), $el.dataset.nama)"
                            class="btn btn-danger btn-sm" aria-label="Hapus data {{ $nama }}">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.9 12.1a2 2 0 01-2 1.9H7.9a2 2 0 01-2-1.9L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10"/></svg>
                            Hapus
                        </button>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <span class="empty-state__icon">
                    <svg fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                </span>
                <p class="text-[.86rem] font-semibold text-stone-800" x-text="hanyaFilterPeriode() ? 'Belum ada kunjungan pada periode ini' : 'Tidak ada data yang cocok'">Tidak ada data yang cocok</p>
                <p class="max-w-[22rem] text-[.72rem] text-stone-500" x-show="hanyaFilterPeriode()">Belum ada kunjungan pada periode ini. Gunakan tombol panah di atas untuk pindah bulan.</p>
                <p class="max-w-[22rem] text-[.72rem] text-stone-500" x-show="!hanyaFilterPeriode()">Coba ubah kata kunci nama, usia, atau alamat — atau tampilkan kembali semua data.</p>
                <button type="button" @click="resetFilters()" class="btn btn-soft btn-sm mt-1">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v6h6M20 20v-6h-6M4 10a8 8 0 0114-3M20 14a8 8 0 01-14 3"/></svg>
                    Tampilkan semua data
                </button>
            </div>
        @endforelse
    </div>
</div>
