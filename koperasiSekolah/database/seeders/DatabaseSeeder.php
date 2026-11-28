<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Khusus Super Admin
        User::updateOrCreate(
            ['email' => 'superadmin@stagnes.sch.id'],
            [
                'name' => 'Super Admin St. Agnes',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
            ]
        );

        // 2. Akun Operator / Admin Koperasi
        User::updateOrCreate(
            ['email' => 'admin@stagnes.sch.id'],
            [
                'name' => 'Admin Koperasi',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // 3. Akun Siswa Dummy
        User::updateOrCreate(
            ['email' => 'siswa@stagnes.sch.id'],
            [
                'name' => 'Siswa St. Agnes',
                'password' => Hash::make('password'),
                'role' => 'student',
            ]
        );

        // Jalankan seeder kategori & produk koperasi
        if (class_exists(CatalogSeeder::class)) {
            $this->call(CatalogSeeder::class);
        }
    }
}