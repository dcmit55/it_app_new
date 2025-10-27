<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyKondisiInAssetsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('assets', function (Blueprint $table) {
            // Hapus dulu kolom kondisi lama jika memang mau hapus (jika ada)
            // Kalau kolom masih ada dan ingin langsung diubah jadi enum, bisa pakai change()

            // Opsi 1: Drop dulu kolom kondisi lama
            // $table->dropColumn('kondisi');

            // Opsi 2: Langsung ubah kolom kondisi jadi enum (lebih mudah)
            $table->enum('kondisi', ['Baik', 'Rusak', 'Perlu Perbaikan', 'Error'])->default('Baik')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('assets', function (Blueprint $table) {
            // Kembalikan ke tipe string jika rollback
            $table->string('kondisi')->default('Baik')->change();
        });
    }
}
