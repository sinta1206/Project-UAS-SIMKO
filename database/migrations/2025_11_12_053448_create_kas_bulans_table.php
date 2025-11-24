<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kas_bulans', function (Blueprint $table) {
            $table->id();
            $table->string('bulan'); 
            $table->decimal('target_per_anggota', 15, 2)->default(0);
            $table->decimal('total_kas_bulan', 15, 2)->default(0);
            $table->decimal('total_keseluruhan', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas_bulans');
    }
};
