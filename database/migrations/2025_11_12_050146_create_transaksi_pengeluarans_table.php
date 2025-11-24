<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('transaksi_pengeluarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggaran_kegiatan_id')->constrained('anggaran_kegiatans')->onDelete('cascade');
            $table->string('deskripsi');
            $table->date('tanggal_transaksi');
            $table->decimal('jumlah', 15, 2);
            $table->string('bukti')->nullable(); // untuk simpan nama file gambar bukti
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_pengeluarans');
    }
};
