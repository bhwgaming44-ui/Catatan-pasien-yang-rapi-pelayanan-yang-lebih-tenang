<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasien')->cascadeOnDelete();
            $table->date('tgl_kunjungan');
            $table->unsignedTinyInteger('bulan')->index();
            $table->unsignedSmallInteger('tahun')->index();
            $table->string('jenis_layanan', 30)->default('UMUM')->index(); // UMUM, ANC, KB, IMUNISASI
            $table->text('keluhan')->nullable();
            $table->string('diagnosa', 255)->nullable();
            $table->text('terapi')->nullable();
            $table->date('hpht')->nullable();
            $table->date('hpl_tp')->nullable();
            $table->date('tgl_kunjungan_ulang')->nullable()->index();
            $table->text('catatan_klinis')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
