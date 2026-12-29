<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ketelitian berat panen naik dari 10 gram (2 desimal) menjadi 1 gram (3 desimal).
     *
     * Total digit ikut naik dari 10 ke 11 supaya rentang angka di depan koma tetap sama.
     * Berat lama yang sudah terlanjur dibulatkan tidak bisa dipulihkan oleh perubahan ini.
     */
    public function up(): void
    {
        Schema::table('aktivitas_praktik', function (Blueprint $table) {
            $table->decimal('jumlah_panen', 11, 3)->nullable()->change();
        });
    }

    /**
     * Kembali ke 2 desimal akan membulatkan lagi berat yang tersimpan sampai 1 gram.
     */
    public function down(): void
    {
        Schema::table('aktivitas_praktik', function (Blueprint $table) {
            $table->decimal('jumlah_panen', 10, 2)->nullable()->change();
        });
    }
};
