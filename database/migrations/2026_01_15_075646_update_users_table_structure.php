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
        Schema::table('users', function (Blueprint $table) {
            // 1. Menghapus kolom yang tidak diperlukan
            $table->dropColumn(['password', 'whatsapp']);

            // 2. Mengubah kolom 'role'
            $table->enum('role', ['admin', 'user', 'checker'])
                ->default('user')
                ->change();

            // 3. Mengubah 'name' menjadi nullable
            $table->string('name', 255)->nullable()->change();

            // 4. Menambahkan kolom baru dengan posisi spesifik (chaining)
            // Kita taruh setelah 'name' agar urutannya rapi (Bio Data)
            // Urutan: name -> tempat_lahir -> tanggal_lahir -> jenis_kelamin ... -> created_at

            $table->string('tempat_lahir', 255)
                ->nullable()
                ->after('name'); // Taruh setelah kolom name

            $table->date('tanggal_lahir')
                ->nullable()
                ->after('tempat_lahir'); // Taruh setelah tempat_lahir

            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])
                ->nullable()
                ->after('tanggal_lahir'); // Taruh setelah tanggal_lahir
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom baru
            $table->dropColumn(['tempat_lahir', 'tanggal_lahir', 'jenis_kelamin']);

            // Kembalikan 'name'
            // Pastikan data tidak ada yang NULL sebelum rollback ini dijalankan
            $table->string('name')->nullable(false)->change();

            // Kembalikan 'role'
            $table->enum('role', ['admin', 'user', 'checker'])->change();

            // Tambahkan kembali kolom lama
            $table->string('password')->nullable();
            $table->string('whatsapp')->nullable();
        });
    }
};
