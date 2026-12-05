<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Pasien;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PasienKunjunganSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Pasien ANC (Ibu Hamil) dari Buku Register Bulan 10-11 2026
        $ancData = [
            ['nama' => 'Ny. Basiti', 'suami' => 'Tn. Ikhwan', 'usia' => 24, 'alamat' => 'Kp. Indah, Iringmulyo', 'tgl' => '2026-10-12', 'hpht' => '2026-09-29', 'diagnosa' => 'G1P0A0', 'catatan' => 'UK 6 mgg 3 hr, TD 90/80, BB 55 kg, DJJ 153 x/m'],
            ['nama' => 'Ny. Firda', 'suami' => 'Tn. Aulia', 'usia' => 30, 'alamat' => 'Jl. Sampir dmc', 'tgl' => '2026-10-10', 'hpht' => '2026-09-10', 'diagnosa' => 'G2P1A0', 'catatan' => 'UK 13 mgg 4 hr, TD 125/80, DJJ 153 x/m'],
            ['nama' => 'Ny. Doren S.', 'suami' => 'Tn. Fera Y.', 'usia' => 26, 'alamat' => 'Jl. Satelit I, Iringmulyo', 'tgl' => '2026-10-26', 'hpht' => '2026-06-27', 'diagnosa' => 'G2P1A0', 'catatan' => 'UK 17 mgg, TD 100/70, BB 50 kg, DJJ 156 x/m'],
            ['nama' => 'Ny. Hanisa A.', 'suami' => 'Tn. Diki', 'usia' => 26, 'alamat' => '15A Iringmulyo', 'tgl' => '2026-10-29', 'hpht' => '2026-08-14', 'diagnosa' => 'G1P0A0', 'catatan' => 'UK 10+4 mgg, TD 100/80, BB 59 kg, DJJ 152 x/m'],
            ['nama' => 'Ny. Deni Nelmita', 'suami' => 'Tn. Putra', 'usia' => null, 'alamat' => '15A Polos', 'tgl' => '2026-11-02', 'hpht' => '2026-10-05', 'diagnosa' => 'G1P0A0', 'catatan' => 'UK 28 mgg, TD 110/80, BB 60 kg, DJJ 146 x/m, LILA 24 cm'],
            ['nama' => 'Ny. Siti Nur A.', 'suami' => 'Tn. Indra S.', 'usia' => 23, 'alamat' => '36 Polos', 'tgl' => '2026-11-02', 'hpht' => '2026-09-13', 'diagnosa' => 'G1P0A0', 'catatan' => 'UK 7 mgg, TD 100/80, BB 54 kg'],
            ['nama' => 'Ny. Pipit', 'suami' => 'Tn. Rudi', 'usia' => 23, 'alamat' => 'Kauman', 'tgl' => '2026-11-04', 'hpht' => '2026-09-25', 'diagnosa' => 'G1P0A0', 'catatan' => 'UK 5+5 mgg, TD 100/70, BB 82 kg'],
            ['nama' => 'Ny. Devitani', 'suami' => 'Tn. Fikri', 'usia' => 24, 'alamat' => 'Jl. Kawi RT. 26', 'tgl' => '2026-11-06', 'hpht' => '2026-07-23', 'diagnosa' => 'G2P1A0', 'catatan' => 'UK 15 mgg, TD 100/60, BB 57 kg, LILA 29 cm, DJJ 147 x/m, HP 085718633285'],
            ['nama' => 'Ny. Binti', 'suami' => 'Tn. Marwan', 'usia' => 28, 'alamat' => 'Komplek Mulyojati', 'tgl' => '2026-11-06', 'hpht' => null, 'diagnosa' => 'G2P1A0', 'catatan' => 'UK 9 mgg, TD 80/60, BB 53 kg'],
        ];

        foreach ($ancData as $item) {
            $pasien = Pasien::create([
                'nama_lengkap' => $item['nama'],
                'usia' => $item['usia'],
                'alamat' => $item['alamat'],
                'nama_suami_ortu' => $item['suami'],
            ]);

            $tgl = Carbon::parse($item['tgl']);
            Kunjungan::create([
                'pasien_id' => $pasien->id,
                'tgl_kunjungan' => $tgl->format('Y-m-d'),
                'bulan' => $tgl->month,
                'tahun' => $tgl->year,
                'jenis_layanan' => 'ANC',
                'keluhan' => 'Kontrol kehamilan (ANC)',
                'diagnosa' => $item['diagnosa'],
                'terapi' => 'Vitamin & Konseling ANC',
                'hpht' => $item['hpht'],
                'hpl_tp' => Kunjungan::hitungHpl($item['hpht']),
                'tgl_kunjungan_ulang' => $tgl->copy()->addMonth()->format('Y-m-d'),
                'catatan_klinis' => $item['catatan'],
            ]);
        }

        // 2. Data Pasien KB dari Buku Register Bulan 11-12 2026
        $kbData = [
            ['nama' => 'Ny. Indah', 'alamat' => '15A', 'tgl' => '2026-11-05', 'terapi' => 'KB Suntik', 'ulang' => '2027-01-28'],
            ['nama' => 'Ny. Ratna', 'alamat' => '24 Tejo Agung', 'tgl' => '2026-11-05', 'terapi' => 'KB Suntik', 'ulang' => '2026-12-03'],
            ['nama' => 'Ny. Fitriani', 'alamat' => '15A', 'tgl' => '2026-11-06', 'terapi' => 'KB Suntik', 'ulang' => '2026-12-04'],
            ['nama' => 'Ny. Eni', 'alamat' => '15A', 'tgl' => '2026-11-06', 'terapi' => 'KB Suntik', 'ulang' => '2027-01-29'],
            ['nama' => 'Ny. Rois', 'alamat' => '15A', 'tgl' => '2026-11-10', 'terapi' => 'KB Suntik', 'ulang' => '2027-02-03'],
            ['nama' => 'Ny. Dian P', 'alamat' => 'Ganjar Agung', 'tgl' => '2026-11-11', 'terapi' => 'KB Suntik', 'ulang' => '2026-12-09'],
            ['nama' => 'Ny. Rusmiah', 'alamat' => '24', 'tgl' => '2026-11-12', 'terapi' => 'KB Suntik', 'ulang' => '2027-02-04'],
            ['nama' => 'Ny. Rodiyah', 'alamat' => '21', 'tgl' => '2026-11-13', 'terapi' => 'KB Suntik', 'ulang' => '2027-02-05'],
            ['nama' => 'Ny. Umi Natun', 'alamat' => '15A', 'tgl' => '2026-11-17', 'terapi' => 'KB Suntik', 'ulang' => '2027-02-09'],
            ['nama' => 'Ny. Nanda', 'alamat' => '24', 'tgl' => '2026-11-17', 'terapi' => 'KB Suntik', 'ulang' => '2026-12-15'],
            ['nama' => 'Ny. Wiwik', 'alamat' => '15A', 'tgl' => '2026-11-18', 'terapi' => 'KB Suntik', 'ulang' => '2027-02-10'],
            ['nama' => 'Ny. Lina', 'alamat' => '15A', 'tgl' => '2026-11-18', 'terapi' => 'IUD', 'ulang' => null],
            ['nama' => 'Ny. Okta', 'alamat' => '15A', 'tgl' => '2026-11-18', 'terapi' => 'KB Suntik', 'ulang' => '2026-12-16'],
            ['nama' => 'Ny. Efi', 'alamat' => '21', 'tgl' => '2026-11-20', 'terapi' => 'Tylo', 'ulang' => '2026-12-18'],
            ['nama' => 'Ny. Dewi', 'alamat' => '38B', 'tgl' => '2026-11-21', 'terapi' => 'Tylo', 'ulang' => '2026-12-19'],
            ['nama' => 'Ny. Siti', 'alamat' => 'Tejo Sari', 'tgl' => '2026-11-23', 'terapi' => 'F2', 'ulang' => '2027-01-21'],
            ['nama' => 'Ny. Ais Aisyah', 'alamat' => 'Klaten', 'tgl' => '2026-11-26', 'terapi' => 'KB Suntik', 'ulang' => '2027-02-18'],
            ['nama' => 'Ny. Jumiaton', 'alamat' => '21C', 'tgl' => '2026-11-26', 'terapi' => 'F2', 'ulang' => '2027-01-24'],
            ['nama' => 'Ny. Neli', 'alamat' => '24', 'tgl' => '2026-11-27', 'terapi' => 'F3', 'ulang' => '2027-02-19'],
            ['nama' => 'Ny. Tarsinah', 'alamat' => 'Asri II', 'tgl' => '2026-11-30', 'terapi' => 'F3', 'ulang' => '2027-02-22'],
            ['nama' => 'Ny. Anis', 'alamat' => '24', 'tgl' => '2026-11-30', 'terapi' => 'Tylo', 'ulang' => '2026-12-28'],
            ['nama' => 'Ny. Eka', 'alamat' => null, 'tgl' => '2026-12-02', 'terapi' => 'Tylo', 'ulang' => '2026-12-30'],
            ['nama' => 'Ny. Susanti', 'alamat' => null, 'tgl' => '2026-12-03', 'terapi' => 'Tylo', 'ulang' => '2027-01-01'],
            ['nama' => 'Ny. Surohmi', 'alamat' => null, 'tgl' => '2026-12-03', 'terapi' => 'F3', 'ulang' => '2027-02-26'],
            ['nama' => 'Ny. Siti Maimunah', 'alamat' => '24', 'tgl' => '2026-12-03', 'terapi' => 'F3', 'ulang' => '2027-02-26'],
        ];

        foreach ($kbData as $item) {
            $pasien = Pasien::create([
                'nama_lengkap' => $item['nama'],
                'alamat' => $item['alamat'],
            ]);

            $tgl = Carbon::parse($item['tgl']);
            Kunjungan::create([
                'pasien_id' => $pasien->id,
                'tgl_kunjungan' => $tgl->format('Y-m-d'),
                'bulan' => $tgl->month,
                'tahun' => $tgl->year,
                'jenis_layanan' => 'KB',
                'keluhan' => 'Pelayanan KB',
                'diagnosa' => 'Akseptor KB',
                'terapi' => $item['terapi'],
                'tgl_kunjungan_ulang' => $item['ulang'],
            ]);
        }

        // 3. Data Pasien Umum / Berobat dari Buku Register Bulan 11-12 2026
        $umumData = [
            ['nama' => 'An. Afifa', 'tgl' => '2026-11-09', 'keluhan' => 'Demam'],
            ['nama' => 'Ny. Neli', 'tgl' => '2026-11-09', 'keluhan' => 'Demam, pusing'],
            ['nama' => 'Ny. Lilis', 'tgl' => '2026-11-09', 'keluhan' => 'Bercak merah'],
            ['nama' => 'Ny. Simpati', 'tgl' => '2026-11-09', 'keluhan' => 'Aslam, mual'],
            ['nama' => 'An. Albini', 'tgl' => '2026-11-10', 'keluhan' => 'Demam, bapil'],
            ['nama' => 'Tn. Prayetno', 'tgl' => '2026-11-10', 'keluhan' => 'Perut melilit, mual'],
            ['nama' => 'An. Balqis', 'tgl' => '2026-11-11', 'keluhan' => 'Muntah 3x, pusing'],
            ['nama' => 'Ny. Asti', 'tgl' => '2026-11-11', 'keluhan' => 'Perut turun'],
            ['nama' => 'Tn. Irwansyah', 'tgl' => '2026-11-13', 'keluhan' => 'Demam, bapil, sakit tenggorokan'],
            ['nama' => 'Ny. Yuni', 'tgl' => '2026-11-16', 'keluhan' => 'Diare 5x, lemes'],
            ['nama' => 'Ny. Ernani', 'tgl' => '2026-11-17', 'keluhan' => 'Mual, muntah, diare 1x'],
            ['nama' => 'Tn. Konaru', 'tgl' => '2026-11-20', 'keluhan' => 'Sakit pada bagian kemaluan'],
            ['nama' => 'Ny. Hasanah', 'tgl' => '2026-11-20', 'keluhan' => 'Sakit perut, pusing'],
            ['nama' => 'An. Rafael', 'tgl' => '2026-11-21', 'keluhan' => 'Batuk, pilek'],
            ['nama' => 'Tn. Rian', 'tgl' => '2026-11-23', 'keluhan' => 'Asma, sesak'],
            ['nama' => 'Ny. Sri Wahyuni', 'tgl' => '2026-11-23', 'keluhan' => 'Bentolan besar'],
            ['nama' => 'Tn. Riyanto', 'tgl' => '2026-11-26', 'keluhan' => 'Sakit kepala, demam, batuk'],
            ['nama' => 'An. Kiara', 'tgl' => '2026-11-27', 'keluhan' => 'Bapil ± 2 minggu, demam, batuk'],
            ['nama' => 'Ny. Suryati', 'tgl' => '2026-11-30', 'keluhan' => 'Sakit bagian punggung'],
            ['nama' => 'Nn. Dila', 'tgl' => '2026-12-01', 'keluhan' => 'Sakit tenggorokan, bapil'],
            ['nama' => 'An. Naima', 'tgl' => '2026-12-01', 'keluhan' => 'Batuk, pilek 3 hari'],
            ['nama' => 'Tn. Rino', 'tgl' => '2026-12-02', 'keluhan' => 'Batuk kering, sakit tenggorokan'],
            ['nama' => 'Ny. Nunik', 'tgl' => '2026-12-02', 'keluhan' => 'Gatal'],
            ['nama' => 'Ny. Surtinah', 'tgl' => '2026-12-03', 'keluhan' => 'Mual'],
            ['nama' => 'An. Aidan', 'tgl' => '2026-12-03', 'keluhan' => 'Batuk'],
            ['nama' => 'An. Bilqis', 'tgl' => '2026-12-03', 'keluhan' => 'Benjolan di leher'],
            ['nama' => 'An. Firdaus', 'tgl' => '2026-12-03', 'keluhan' => 'Sakit tenggorokan'],
            ['nama' => 'An. Hanil', 'tgl' => '2026-12-03', 'keluhan' => 'Demam, batuk'],
        ];

        foreach ($umumData as $item) {
            $pasien = Pasien::create([
                'nama_lengkap' => $item['nama'],
            ]);

            $tgl = Carbon::parse($item['tgl']);
            Kunjungan::create([
                'pasien_id' => $pasien->id,
                'tgl_kunjungan' => $tgl->format('Y-m-d'),
                'bulan' => $tgl->month,
                'tahun' => $tgl->year,
                'jenis_layanan' => 'UMUM',
                'keluhan' => $item['keluhan'],
            ]);
        }
    }
}
