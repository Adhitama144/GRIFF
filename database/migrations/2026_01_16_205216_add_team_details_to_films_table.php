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
        Schema::table('films', function (Blueprint $table) {
            // Mengubah tipe data kolom session_id menjadi uuid
            $table->uuid('session_id')->nullable()->change();
            // Menambahkan kolom nama tim setelah kolom description
            // Menggunakan nullable() agar data lama tidak error
            $table->string('team_name')->nullable()->after('description');
            // Menambahkan kolom anggota, tipe text agar bisa menampung banyak nama
            $table->text('members')->nullable()->after('team_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('films', function (Blueprint $table) {
            // Menghapus kolom jika migrasi di-rollback
            $table->dropColumn(['team_name', 'members']);
        });
    }
};
