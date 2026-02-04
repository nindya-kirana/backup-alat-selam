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
        Schema::table('return_items', function (Blueprint $table) {
            // Tambahkan kolom denda_kerusakan setelah total_denda
            $table->decimal('denda_kerusakan', 12, 2)->default(0)->after('total_denda');
        });
    }

    public function down(): void
    {
        Schema::table('return_items', function (Blueprint $table) {
            // Hapus kolom jika migrasi di-rollback
            $table->dropColumn('denda_kerusakan');
        });
    }
};
