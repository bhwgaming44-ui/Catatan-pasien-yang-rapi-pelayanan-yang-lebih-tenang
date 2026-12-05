<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pasien', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap', 150)->index();
            $table->integer('usia')->nullable()->index();
            $table->string('satuan_usia', 15)->default('tahun');
            $table->text('alamat')->nullable();
            $table->string('nama_suami_ortu', 150)->nullable();
            $table->string('no_hp', 25)->nullable();
            $table->string('foto_profil')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pasien');
    }
};
