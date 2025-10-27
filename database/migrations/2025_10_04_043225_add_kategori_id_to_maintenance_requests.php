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
        Schema::table('maintenance_requests', function (Blueprint $table) {
            // Menambahkan kolom kategori_id untuk relasi ke tabel kategoris
            $table->unsignedBigInteger('kategori_id')->nullable()->after('description');  // Kolom kategori_id yang bisa null

            // Menambahkan foreign key untuk menghubungkan kategori_id dengan kolom id di tabel kategoris
            $table->foreign('kategori_id')
                ->references('id')  // Merujuk ke kolom 'id' di tabel 'kategoris'
                ->on('kategori')  // Menunjukkan tabel 'kategoris' yang menjadi referensi
                ->onDelete('set null');  // Jika kategori dihapus, set kategori_id menjadi null
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('maintenance_requests', function (Blueprint $table) {
            // Menghapus foreign key dan kolom kategori_id
            $table->dropForeign(['kategori_id']);
            $table->dropColumn('kategori_id');
        });
    }
};
