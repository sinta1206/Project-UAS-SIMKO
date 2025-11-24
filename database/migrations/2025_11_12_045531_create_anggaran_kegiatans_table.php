<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('anggaran_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->string('kegiatan');
            $table->date('tanggal_terlaksana');
            $table->decimal('anggaran', 15, 2);
            $table->enum('status', ['terlaksana', 'belum terlaksana'])->default('belum terlaksana');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggaran_kegiatans');
    }
};
