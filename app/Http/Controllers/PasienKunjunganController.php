<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Pasien;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PasienKunjunganController extends Controller
{
    public function dashboard()
    {
        $hariIni = Carbon::now('Asia/Jakarta')->startOfDay();
        $mingguIni = $hariIni->copy()->addDays(7);

        $totalPasien = Pasien::count();
        $kunjunganBulanIni = Kunjungan::where('bulan', $hariIni->month)
            ->where('tahun', $hariIni->year)
            ->count();
        $kunjunganHariIni = Kunjungan::whereDate('tgl_kunjungan', $hariIni)->count();
        $totalAnc = Kunjungan::where('jenis_layanan', 'ANC')->count();
        $totalKb = Kunjungan::where('jenis_layanan', 'KB')->count();

        // Distribusi layanan untuk panel ringkasan dashboard.
        $distribusi = Kunjungan::selectRaw('jenis_layanan, count(*) as total')
            ->groupBy('jenis_layanan')
            ->pluck('total', 'jenis_layanan');

        // Tren kunjungan 12 bulan pada tahun berjalan.
        $trenBulanan = Kunjungan::selectRaw('bulan, count(*) as total')
            ->where('tahun', $hariIni->year)
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $trenBulanan = collect(range(1, 12))
            ->mapWithKeys(fn ($bulan) => [$bulan => (int) ($trenBulanan[$bulan] ?? 0)]);

        $kunjunganUlangCount = Kunjungan::whereBetween('tgl_kunjungan_ulang', [$hariIni->format('Y-m-d'), $mingguIni->format('Y-m-d')])
            ->count();

        $kunjunganUlangHariIni = Kunjungan::whereDate('tgl_kunjungan_ulang', $hariIni)->count();

        $kunjunganTerbaru = Kunjungan::with('pasien')
            ->latest('tgl_kunjungan')
            ->take(8)
            ->get();

        return view('dashboard', compact(
            'totalPasien',
            'kunjunganBulanIni',
            'kunjunganHariIni',
            'totalAnc',
            'totalKb',
            'distribusi',
            'trenBulanan',
            'kunjunganUlangCount',
            'kunjunganUlangHariIni',
            'kunjunganTerbaru'
        ));
    }

    public function kunjunganUlang(Request $request)
    {
        $hariIni = Carbon::now('Asia/Jakarta')->startOfDay();
        $mingguIni = $hariIni->copy()->addDays(7);
        $status = $request->get('status', 'minggu_ini');

        $counts = [
            'hari_ini' => Kunjungan::whereDate('tgl_kunjungan_ulang', $hariIni)->count(),
            'minggu_ini' => Kunjungan::whereBetween('tgl_kunjungan_ulang', [$hariIni->format('Y-m-d'), $mingguIni->format('Y-m-d')])->count(),
            'terlewat' => Kunjungan::whereNotNull('tgl_kunjungan_ulang')->whereDate('tgl_kunjungan_ulang', '<', $hariIni)->count(),
        ];

        $query = Kunjungan::with('pasien')->whereNotNull('tgl_kunjungan_ulang');

        if ($request->filled('nama')) {
            $nama = $request->nama;
            $query->whereHas('pasien', fn ($q) => $q->where('nama_lengkap', 'like', "%{$nama}%"));
        }

        match ($status) {
            'hari_ini' => $query->whereDate('tgl_kunjungan_ulang', $hariIni),
            'minggu_ini' => $query->whereBetween('tgl_kunjungan_ulang', [$hariIni->format('Y-m-d'), $mingguIni->format('Y-m-d')]),
            'bulan_ini' => $query->whereMonth('tgl_kunjungan_ulang', $hariIni->month)->whereYear('tgl_kunjungan_ulang', $hariIni->year),
            'terlewat' => $query->whereDate('tgl_kunjungan_ulang', '<', $hariIni),
            default => null,
        };

        $jadwal = $query->orderBy('tgl_kunjungan_ulang')->paginate(20)->withQueryString();

        return view('kunjungan.ulang', compact('jadwal', 'status', 'counts'));
    }

    private function buildFilteredQuery(Request $request)
    {
        $query = Kunjungan::with('pasien');

        if ($request->filled('nama')) {
            $nama = $request->nama;
            $query->whereHas('pasien', fn ($q) => $q->where('nama_lengkap', 'like', "%{$nama}%"));
        }

        if ($request->filled('usia')) {
            $usia = (int) $request->usia;
            $query->whereHas('pasien', fn ($q) => $q->where('usia', $usia));
        }

        if ($request->filled('alamat')) {
            $alamat = $request->alamat;
            $query->whereHas('pasien', fn ($q) => $q->where('alamat', 'like', "%{$alamat}%"));
        }

        if ($request->filled('bulan')) {
            $query->where('bulan', (int) $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', (int) $request->tahun);
        }

        if ($request->filled('jenis_layanan')) {
            $query->where('jenis_layanan', $request->jenis_layanan);
        }

        return $query;
    }

    public function index(Request $request)
    {
        $kunjungan = $this->buildFilteredQuery($request)
            ->orderByDesc('tgl_kunjungan')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        if ($request->ajax() || $request->boolean('partial')) {
            return view('kunjungan._table', compact('kunjungan'));
        }

        $tahunList = range(2026, 2050);

        $pasienList = Pasien::query()
            ->withCount('kunjungan')
            ->orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'usia', 'satuan_usia', 'alamat', 'nama_suami_ortu', 'no_hp']);

        return view('kunjungan.index', compact('kunjungan', 'tahunList', 'pasienList'));
    }

    public function showPasien(Pasien $pasien)
    {
        $kunjungan = $pasien->kunjungan()
            ->orderByDesc('tgl_kunjungan')
            ->orderByDesc('id')
            ->get();

        $totalKunjungan = $kunjungan->count();
        $pertama = $kunjungan->last();
        $terakhir = $kunjungan->first();

        $kontrolBerikutnya = $kunjungan
            ->filter(fn ($k) => $k->tgl_kunjungan_ulang && $k->tgl_kunjungan_ulang->gte(today()))
            ->sortBy(fn ($k) => $k->tgl_kunjungan_ulang->timestamp)
            ->first();

        $kontrolTerakhir = $kunjungan
            ->filter(fn ($k) => $k->tgl_kunjungan_ulang)
            ->sortByDesc(fn ($k) => $k->tgl_kunjungan_ulang->timestamp)
            ->first();

        $ancTerakhir = $kunjungan->first(
            fn ($k) => $k->jenis_layanan === 'ANC' && $k->hpht
        );

        $jumlahLayanan = $kunjungan->groupBy('jenis_layanan')->map->count();
        $layananDominan = $jumlahLayanan->sortDesc()->keys()->first();

        $labelLayanan = [
            'UMUM' => 'Umum / Berobat',
            'ANC' => 'ANC (Ibu Hamil)',
            'KB' => 'KB',
            'IMUNISASI' => 'Imunisasi / Bayi',
        ];

        $usiaKehamilan = null;
        if ($ancTerakhir?->hpht) {
            $minggu = (int) $ancTerakhir->hpht->diffInWeeks(today(), false);
            if ($minggu >= 0 && $minggu <= 45) {
                $usiaKehamilan = $minggu;
            }
        }

        $riwayat = $kunjungan->map(function (Kunjungan $k) {
            $kontrol = $k->tgl_kunjungan_ulang;

            return [
                'id' => $k->id,
                'layanan' => $k->jenis_layanan,
                'hari' => $k->tgl_kunjungan?->format('d'),
                'bulan' => $k->tgl_kunjungan?->locale('id')->translatedFormat('M'),
                'tahun' => $k->tgl_kunjungan?->format('Y'),
                'tanggal' => $k->tgl_kunjungan?->locale('id')->translatedFormat('l, d F Y'),
                'keluhan' => $k->keluhan,
                'diagnosa' => $k->diagnosa,
                'terapi' => $k->terapi,
                'hpht' => $k->hpht?->format('d/m/Y'),
                'hpl' => $k->hpl_tp?->format('d/m/Y'),
                'kontrol' => $kontrol?->format('d/m/Y'),
                'kontrol_class' => $kontrol?->isToday() ? 'badge-anc' : 'badge-soft',
                'kontrol_label' => $kontrol
                    ? ($kontrol->isToday() ? 'Hari ini' : $kontrol->format('d/m/Y'))
                    : null,
                'kontrol_lewat' => $kontrol ? $kontrol->lt(today()) : false,
                'catatan' => $k->catatan_klinis,
                'cari' => mb_strtolower(implode(' ', array_filter([
                    $k->tgl_kunjungan?->locale('id')->translatedFormat('d F Y'),
                    $k->jenis_layanan,
                    $k->keluhan,
                    $k->diagnosa,
                    $k->terapi,
                    $k->catatan_klinis,
                ]))),
            ];
        })->values();

        return view('pasien.show', compact(
            'pasien',
            'kunjungan',
            'totalKunjungan',
            'pertama',
            'terakhir',
            'kontrolBerikutnya',
            'kontrolTerakhir',
            'ancTerakhir',
            'jumlahLayanan',
            'layananDominan',
            'labelLayanan',
            'usiaKehamilan',
            'riwayat'
        ));
    }

    public function rekapTahun(Request $request)
    {
        $tahun = (int) $request->get('tahun', 2026);
        $tahunList = range(2026, 2050);

        $rekapBulan = [];
        for ($b = 1; $b <= 12; $b++) {
            $rekapBulan[$b] = [
                'total' => Kunjungan::where('tahun', $tahun)->where('bulan', $b)->count(),
                'anc' => Kunjungan::where('tahun', $tahun)->where('bulan', $b)->where('jenis_layanan', 'ANC')->count(),
                'kb' => Kunjungan::where('tahun', $tahun)->where('bulan', $b)->where('jenis_layanan', 'KB')->count(),
                'umum' => Kunjungan::where('tahun', $tahun)->where('bulan', $b)->where('jenis_layanan', 'UMUM')->count(),
            ];
        }

        return view('rekap.tahun', compact('tahun', 'tahunList', 'rekapBulan'));
    }

    public function bandingkan(Request $request)
    {
        $tahunList = range(2026, 2050);

        $tahunA = (int) $request->get('tahun_a', 2026);
        $bulanA = (int) $request->get('bulan_a', 11);

        $tahunB = (int) $request->get('tahun_b', 2027);
        $bulanB = (int) $request->get('bulan_b', 11);

        $dataA = Kunjungan::with('pasien')
            ->where('tahun', $tahunA)
            ->where('bulan', $bulanA)
            ->orderBy('tgl_kunjungan')
            ->get();

        $dataB = Kunjungan::with('pasien')
            ->where('tahun', $tahunB)
            ->where('bulan', $bulanB)
            ->orderBy('tgl_kunjungan')
            ->get();

        return view('rekap.bandingkan', compact(
            'tahunList',
            'tahunA',
            'bulanA',
            'tahunB',
            'bulanB',
            'dataA',
            'dataB'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pasien_id' => 'nullable|integer|exists:pasien,id',
            'nama_lengkap' => 'required|string|max:150',
            'usia' => 'nullable|integer|min:0|max:120',
            'satuan_usia' => 'nullable|in:tahun,bulan,hari',
            'alamat' => 'nullable|string',
            'nama_suami_ortu' => 'nullable|string|max:150',
            'no_hp' => 'nullable|string|max:25',
            'tgl_kunjungan' => 'required|date',
            'jenis_layanan' => 'required|in:UMUM,ANC,KB,IMUNISASI',
            'keluhan' => 'nullable|string',
            'diagnosa' => 'nullable|string|max:255',
            'terapi' => 'nullable|string',
            'hpht' => 'nullable|date',
            'tgl_kunjungan_ulang' => 'nullable|date',
            'catatan_klinis' => 'nullable|string',
        ]);

        $identitas = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'usia' => $validated['usia'] ?? null,
            'satuan_usia' => $validated['satuan_usia'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'nama_suami_ortu' => $validated['nama_suami_ortu'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
        ];

        if (! empty($validated['pasien_id'])) {
            // Pasien lama: kunjungan menempel ke data yang sudah ada, tidak membuat duplikat.
            $pasien = Pasien::findOrFail($validated['pasien_id']);
            $pasien->update(array_filter($identitas, fn ($v) => $v !== null && $v !== ''));
            $pesan = 'Kunjungan ' . $pasien->nama_lengkap . ' berhasil dicatat.';
        } else {
            $pasien = Pasien::create([
                'nama_lengkap' => $identitas['nama_lengkap'],
                'usia' => $identitas['usia'],
                'satuan_usia' => $identitas['satuan_usia'] ?? 'tahun',
                'alamat' => $identitas['alamat'],
                'nama_suami_ortu' => $identitas['nama_suami_ortu'],
                'no_hp' => $identitas['no_hp'],
            ]);
            $pesan = 'Pasien baru dan kunjungan berhasil ditambahkan.';
        }
        $tgl = Carbon::parse($validated['tgl_kunjungan']);
        $hpht = $validated['hpht'] ?? null;

        Kunjungan::create([
            'pasien_id' => $pasien->id,
            'tgl_kunjungan' => $tgl->format('Y-m-d'),
            'bulan' => $tgl->month,
            'tahun' => $tgl->year,
            'jenis_layanan' => $validated['jenis_layanan'],
            'keluhan' => $validated['keluhan'] ?? null,
            'diagnosa' => $validated['diagnosa'] ?? null,
            'terapi' => $validated['terapi'] ?? null,
            'hpht' => $hpht,
            'hpl_tp' => Kunjungan::hitungHpl($hpht),
            'tgl_kunjungan_ulang' => $validated['tgl_kunjungan_ulang'] ?? null,
            'catatan_klinis' => $validated['catatan_klinis'] ?? null,
        ]);

        return redirect()->route('kunjungan.index')->with('success', $pesan);
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'usia' => 'nullable|integer|min:0|max:120',
            'satuan_usia' => 'nullable|in:tahun,bulan,hari',
            'alamat' => 'nullable|string',
            'nama_suami_ortu' => 'nullable|string|max:150',
            'no_hp' => 'nullable|string|max:25',
            'tgl_kunjungan' => 'required|date',
            'jenis_layanan' => 'required|in:UMUM,ANC,KB,IMUNISASI',
            'keluhan' => 'nullable|string',
            'diagnosa' => 'nullable|string|max:255',
            'terapi' => 'nullable|string',
            'hpht' => 'nullable|date',
            'tgl_kunjungan_ulang' => 'nullable|date',
            'catatan_klinis' => 'nullable|string',
        ]);

        $pasien = $kunjungan->pasien;

        $pasien->update([
            'nama_lengkap' => $validated['nama_lengkap'],
            'usia' => $validated['usia'] ?? null,
            'satuan_usia' => $validated['satuan_usia'] ?? 'tahun',
            'alamat' => $validated['alamat'] ?? null,
            'nama_suami_ortu' => $validated['nama_suami_ortu'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
        ]);

        $tgl = Carbon::parse($validated['tgl_kunjungan']);
        $hpht = $validated['hpht'] ?? null;

        $kunjungan->update([
            'tgl_kunjungan' => $tgl->format('Y-m-d'),
            'bulan' => $tgl->month,
            'tahun' => $tgl->year,
            'jenis_layanan' => $validated['jenis_layanan'],
            'keluhan' => $validated['keluhan'] ?? null,
            'diagnosa' => $validated['diagnosa'] ?? null,
            'terapi' => $validated['terapi'] ?? null,
            'hpht' => $hpht,
            'hpl_tp' => Kunjungan::hitungHpl($hpht),
            'tgl_kunjungan_ulang' => $validated['tgl_kunjungan_ulang'] ?? null,
            'catatan_klinis' => $validated['catatan_klinis'] ?? null,
        ]);

        return back()->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();
        return back()->with('success', 'Data kunjungan berhasil dihapus.');
    }

    public function exportCsv(Request $request)
    {
        $rows = $this->buildFilteredQuery($request)
            ->orderBy('tgl_kunjungan')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Data Pasien');

        $totalRows = $rows->count();
        $lastCol = 'M';

        // Baris 1: Banner Judul Gelap (seperti tabel laporan profesional)
        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->setCellValue('A1', "REKAP DATA PASIEN PRAKTEK BIDAN EVI YUZANA IHSAN, AMD.KEB ({$totalRows} baris)");
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
                'color' => ['rgb' => 'FFFFFF'],
                'name' => 'Calibri',
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '08332C'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Baris 2: Header Kolom Hijau Tua
        $headers = [
            'No',
            'Hari',
            'Tgl Kunjungan',
            'Nama Lengkap',
            'Usia',
            'Alamat',
            'Layanan',
            'Keluhan',
            'Diagnosa',
            'Terapi / Obat / KB',
            'HPHT',
            'HPL / TP',
            'Tgl Kunjungan Ulang',
        ];
        $sheet->fromArray($headers, null, 'A2');
        $sheet->getStyle("A2:{$lastCol}2")->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 10.5,
                'color' => ['rgb' => 'FFFFFF'],
                'name' => 'Calibri',
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '0E4B42'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CFE2D8'],
                ],
            ],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(23);

        // Baris 3+: Data tersusun rapi dengan zebra striping
        $rowNum = 3;
        foreach ($rows as $i => $row) {
            $usiaText = $row->pasien?->usia
                ? $row->pasien->usia . ' ' . ($row->pasien->satuan_usia ?? 'tahun')
                : '-';

            $sheet->fromArray([
                $i + 1,
                $row->tgl_kunjungan?->translatedFormat('l') ?? '-',
                $row->tgl_kunjungan?->format('d/m/Y') ?? '-',
                $row->pasien->nama_lengkap ?? '-',
                $usiaText,
                $row->pasien->alamat ?? '-',
                $row->jenis_layanan,
                $row->keluhan ?? '-',
                $row->diagnosa ?? '-',
                $row->terapi ?? '-',
                $row->hpht?->format('d/m/Y') ?? '-',
                $row->hpl_tp?->format('d/m/Y') ?? '-',
                $row->tgl_kunjungan_ulang?->format('d/m/Y') ?? '-',
            ], null, "A{$rowNum}");

            $bgColor = ($i % 2 === 0) ? 'FFFFFF' : 'EDF7F2';
            $sheet->getStyle("A{$rowNum}:{$lastCol}{$rowNum}")->applyFromArray([
                'font' => [
                    'size' => 10,
                    'color' => ['rgb' => '16241F'],
                    'name' => 'Calibri',
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $bgColor],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'B4CFC2'],
                    ],
                ],
            ]);

            $sheet->getStyle("A{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("B{$rowNum}:C{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("E{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("G{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("K{$rowNum}:M{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getRowDimension($rowNum)->setRowHeight(20);

            $rowNum++;
        }

        // Auto-fit lebar seluruh kolom + Freeze Pane + AutoFilter
        foreach (range('A', $lastCol) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->freezePane('A3');
        $sheet->setAutoFilter("A2:{$lastCol}" . max(2, $rowNum - 1));

        $filename = 'rekap_pasien_bidan_evi_' . Carbon::now('Asia/Jakarta')->format('Ymd_His') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
