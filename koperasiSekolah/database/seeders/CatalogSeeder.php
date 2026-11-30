<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        // Bersihkan link gambar eksternal lama agar semua produk memakai placeholder bersih sampai foto asli diunggah
        Product::where('image', 'like', 'http%')->update(['image' => null]);

        $categoriesData = [
            'Seragam & Atribut',
            'Alat Tulis & Kantor',
            'Buku & Modul',
            'Makanan & Minuman',
            'Perlengkapan Olahraga & Pramuka',
        ];

        $categories = [];
        foreach ($categoriesData as $catName) {
            $categories[$catName] = Category::firstOrCreate(['name' => $catName]);
        }

        $products = [
            // --- SERAGAM & ATRIBUT ---
            [
                'category_id' => $categories['Seragam & Atribut']->id,
                'name' => 'Kemeja Seragam Putih',
                'price' => 95000,
                'stock' => 20,
                'description' => 'Kemeja seragam sekolah putih lengan pendek bahan katun Oxford adem.',
                'image' => null,
            ],
            [
                'category_id' => $categories['Seragam & Atribut']->id,
                'name' => 'Celana Seragam Biru SMP',
                'price' => 110000,
                'stock' => 15,
                'description' => 'Celana seragam panjang bahan Drill tebal dan rapi.',
                'image' => null,
            ],
            [
                'category_id' => $categories['Seragam & Atribut']->id,
                'name' => 'Rok Seragam Rempel Panjang',
                'price' => 105000,
                'stock' => 15,
                'description' => 'Rok seragam rempel sekolah dengan karet pinggang nyaman.',
                'image' => null,
            ],
            [
                'category_id' => $categories['Seragam & Atribut']->id,
                'name' => 'Baju Olahraga Sekolah',
                'price' => 85000,
                'stock' => 20,
                'description' => 'Setelan kaos olahraga resmi SMPK Santa Agnes.',
                'image' => null,
            ],
            [
                'category_id' => $categories['Seragam & Atribut']->id,
                'name' => 'Dasi Sekolah Logo St. Agnes',
                'price' => 15000,
                'stock' => 50,
                'description' => 'Dasi seragam bordir logo resmi SMPK St. Agnes Surabaya.',
                'image' => null,
            ],
            [
                'category_id' => $categories['Seragam & Atribut']->id,
                'name' => 'Topi Sekolah SMP Logo St. Agnes',
                'price' => 25000,
                'stock' => 40,
                'description' => 'Topi upacara biru putih dengan bordir identitas sekolah.',
                'image' => null,
            ],
            [
                'category_id' => $categories['Seragam & Atribut']->id,
                'name' => 'Ikat Pinggang Hitam Logo OSIS',
                'price' => 20000,
                'stock' => 30,
                'description' => 'Ikat pinggang sekolah bahan sintetis tebal dan kuat.',
                'image' => null,
            ],
            [
                'category_id' => $categories['Seragam & Atribut']->id,
                'name' => 'Kaos Kaki Putih Logo St. Agnes',
                'price' => 12000,
                'stock' => 60,
                'description' => 'Kaos kaki putih bahan katun menyerap keringat.',
                'image' => null,
            ],

            // --- BUKU & MODUL ---
            [
                'category_id' => $categories['Buku & Modul']->id,
                'name' => 'Buku Tulis 38 Lembar',
                'price' => 5000,
                'stock' => 100,
                'description' => 'Buku tulis untuk mencatat pelajaran harian.',
                'image' => null,
            ],
            [
                'category_id' => $categories['Buku & Modul']->id,
                'name' => 'Buku Tulis 58 Lembar',
                'price' => 8000,
                'stock' => 80,
                'description' => 'Buku tulis tebal 58 lembar kertas halus.',
                'image' => null,
            ],
            [
                'category_id' => $categories['Buku & Modul']->id,
                'name' => 'Buku Gambar A4',
                'price' => 12000,
                'stock' => 40,
                'description' => 'Buku gambar ukuran A4 kertas tebal untuk seni budaya.',
                'image' => null,
            ],
            [
                'category_id' => $categories['Buku & Modul']->id,
                'name' => 'Modul Matematika SMP Kurikulum Merdeka',
                'price' => 55000,
                'stock' => 35,
                'description' => 'Buku modul latihan soal dan pembahasan Matematika.',
                'image' => null,
            ],

            // --- ALAT TULIS & KANTOR ---
            [
                'category_id' => $categories['Alat Tulis & Kantor']->id,
                'name' => 'Pulpen Gel Hitam 0.5mm',
                'price' => 4000,
                'stock' => 120,
                'description' => 'Pulpen tinta gel hitam pekat dan lancar.',
                'image' => null,
            ],
            [
                'category_id' => $categories['Alat Tulis & Kantor']->id,
                'name' => 'Pensil 2B Ujian',
                'price' => 5000,
                'stock' => 100,
                'description' => 'Pensil kayu 2B standar ujian komputer.',
                'image' => null,
            ],
            [
                'category_id' => $categories['Alat Tulis & Kantor']->id,
                'name' => 'Penghapus Pensil Hitam',
                'price' => 4000,
                'stock' => 80,
                'description' => 'Penghapus bersih tanpa meninggalkan bekas di kertas.',
                'image' => null,
            ],
            [
                'category_id' => $categories['Alat Tulis & Kantor']->id,
                'name' => 'Penggaris Transparan 30cm',
                'price' => 3500,
                'stock' => 60,
                'description' => 'Penggaris mika bening ukuran 30 cm.',
                'image' => null,
            ],

            // --- MAKANAN & MINUMAN ---
            [
                'category_id' => $categories['Makanan & Minuman']->id,
                'name' => 'Air Mineral Botol 600ml',
                'price' => 4000,
                'stock' => 100,
                'description' => 'Air mineral segar dalam kemasan botol.',
                'image' => null,
            ],
            [
                'category_id' => $categories['Makanan & Minuman']->id,
                'name' => 'Roti Manis Cokelat Koperasi',
                'price' => 5000,
                'stock' => 30,
                'description' => 'Roti lembut isi cokelat siap santap saat istirahat.',
                'image' => null,
            ],
            [
                'category_id' => $categories['Makanan & Minuman']->id,
                'name' => 'Susu UHT Cokelat 200ml',
                'price' => 6000,
                'stock' => 45,
                'description' => 'Susu UHT rasa cokelat kaya nutrisi.',
                'image' => null,
            ],

            // --- PERLENGKAPAN OLAHRAGA & PRAMUKA ---
            [
                'category_id' => $categories['Perlengkapan Olahraga & Pramuka']->id,
                'name' => 'Set Kacu & Ring Pramuka',
                'price' => 15000,
                'stock' => 40,
                'description' => 'Set hasduk merah putih dan ring penggalang.',
                'image' => null,
            ],
            [
                'category_id' => $categories['Perlengkapan Olahraga & Pramuka']->id,
                'name' => 'Bola Voli Training Sekolah',
                'price' => 150000,
                'stock' => 5,
                'description' => 'Bola voli standar latihan ekstrakurikuler sekolah.',
                'image' => null,
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}