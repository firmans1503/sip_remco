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
        Schema::create('rekap_laporan', function (Blueprint $table) {
            $table->bigIncrements('id_rekap');
            $table->string('periode'); // minggu, bulan, tahun
            $table->string('nama_pegawai');
            $table->string('nip')->nullable();
            $table->enum('bagian', ['Produksi 1', 'Produksi 2']);
            $table->decimal('total_kerja', 10, 2);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekap_laporan');
    }
};
