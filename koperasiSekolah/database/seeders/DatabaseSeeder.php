<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Super Admin
        User::updateOrCreate(
            ['email' => 'superadmin@stagnes.sch.id'],
            [
                'name' => 'Super Admin St. Agnes',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
            ]
        );

        // 2. Akun Admin Koperasi
        User::updateOrCreate(
            ['email' => 'admin@stagnes.sch.id'],
            [
                'name' => 'Admin Koperasi',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // 3. Akun Siswa / Pembeli
        User::updateOrCreate(
            ['email' => 'siswa@stagnes.sch.id'],
            [
                'name' => 'Siswa St. Agnes',
                'password' => Hash::make('password'),
                'role' => 'student',
            ]
        );

        // 4. Data Kategori & Produk Koperasi
        $this->call([
            CatalogSeeder::class,
        ]);
    }
}