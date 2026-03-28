<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            // 1. Menghapus kolom alamat
            $table->dropColumn('alamat');
            
            // 2. Menambah kolom foto_ktp (biasanya string untuk menyimpan path/nama file)
            // Dibuat nullable agar tidak error jika data lama kosong
            $table->string('foto_ktp')->after('whatsapp')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('foto_ktp');
            $table->text('alamat')->nullable();
        });
    }
};