<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            if (!Schema::hasColumn('assets', 'pemilik')) {
                $table->foreignId('pemilik')
                    ->nullable()
                    ->constrained('users')
                    ->onDelete('cascade')
                    ->after('name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            if (Schema::hasColumn('assets', 'pemilik')) {
                $table->dropForeign(['pemilik']);
                $table->dropColumn('pemilik');
            }
        });
    }
};
