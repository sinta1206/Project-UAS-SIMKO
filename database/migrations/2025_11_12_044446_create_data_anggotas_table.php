<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('data_anggotas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');

        $table->string('nama_lengkap');
        $table->string('email');
        $table->string('alamat');
        $table->string('no_telepon', 20);
        $table->string('divisi');
        $table->date('tanggal_bergabung');
        $table->enum('status', ['aktif', 'non-aktif'])->default('aktif');

        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('data_anggotas');
    }
};
