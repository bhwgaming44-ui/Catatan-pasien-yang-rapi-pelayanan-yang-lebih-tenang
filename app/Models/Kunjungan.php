<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kunjungan extends Model
{
    use HasFactory;

    protected $table = 'kunjungan';

    protected $fillable = [
        'pasien_id',
        'tgl_kunjungan',
        'bulan',
        'tahun',
        'jenis_layanan',
        'keluhan',
        'diagnosa',
        'terapi',
        'hpht',
        'hpl_tp',
        'tgl_kunjungan_ulang',
        'catatan_klinis',
    ];

    protected $casts = [
        'tgl_kunjungan' => 'date',
        'hpht' => 'date',
        'hpl_tp' => 'date',
        'tgl_kunjungan_ulang' => 'date',
    ];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    /**
     * Hitung HPL/TP otomatis menggunakan Rumus Naegele (+7 hari, -3 bulan, +1 tahun).
     */
    public static function hitungHpl(?string $hpht): ?string
    {
        if (!$hpht) {
            return null;
        }
        return Carbon::parse($hpht)
            ->addDays(7)
            ->subMonths(3)
            ->addYear()
            ->format('Y-m-d');
    }
}
