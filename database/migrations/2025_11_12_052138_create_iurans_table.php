<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iurans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('data_anggota_id')->constrained('data_anggotas')->onDelete('cascade');

            $table->string('bulan_pembayaran');
            $table->date('tanggal_bayar');
            $table->decimal('jumlah_iuran', 15, 2);
            $table->enum('status', ['lunas', 'belum lunas'])->default('belum lunas');
            $table->string('bukti')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iurans');
    }
};
