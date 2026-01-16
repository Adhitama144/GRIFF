<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Menggunakan updateOrCreate agar jika dijalankan 2x tidak error (duplikat)
        User::updateOrCreate(
            ['email' => 'adhitamaafriansyah543143@gmail.com'], // Kunci pencarian
            [
                'name'          => 'Adhitama Afriansyah', // Nama disesuaikan
                'role'          => 'admin',
                // Data pelengkap (silakan sesuaikan jika perlu)
                'tempat_lahir'  => 'Jakarta',
                'tanggal_lahir' => '1995-01-01',
                'jenis_kelamin' => 'Laki-laki',
            ]
        );

        User::updateOrCreate(
            ['email' => 'hanifcraft25@gmail.com'], // Kunci pencarian
            [
                'name'          => 'Adhitama Afriansyah', // Nama disesuaikan
                'role'          => 'admin',
                // Data pelengkap (silakan sesuaikan jika perlu)
                'tempat_lahir'  => 'Jakarta',
                'tanggal_lahir' => '1995-01-01',
                'jenis_kelamin' => 'Laki-laki',
            ]
        );
    }
}
