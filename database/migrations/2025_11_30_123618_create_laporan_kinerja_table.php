<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laporan_kinerja', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pegawai');
            $table->string('nip')->nullable();
            $table->string('bagian');
            $table->date('tanggal');
            $table->string('shift');
            $table->string('jenis_kerja');
            $table->time('jam_masuk');
            $table->time('jam_keluar');
            $table->decimal('total_kerja', 5, 2);
            $table->text('catatan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_kinerja');
    }
};
