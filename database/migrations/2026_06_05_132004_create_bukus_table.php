<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi (Membangun tabel).
     */
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 255);
            $table->text('deskripsi');
            $table->timestamps();
        });
    }

    /**
     * Balikkan migrasi (Menghancurkan tabel).
     */
    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
