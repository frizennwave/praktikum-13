<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name'        => 'Elektronik',
                'description' => 'Produk-produk elektronik seperti laptop, HP, dan aksesoris.',
            ],
            [
                'name'        => 'Pakaian',
                'description' => 'Pakaian pria, wanita, dan anak-anak dari berbagai merek.',
            ],
            [
                'name'        => 'Makanan & Minuman',
                'description' => 'Aneka makanan ringan, minuman, dan produk dapur.',
            ],
            [
                'name'        => 'Perabot Rumah',
                'description' => 'Furnitur, dekorasi, dan kebutuhan rumah tangga.',
            ],
            [
                'name'        => 'Olahraga',
                'description' => 'Peralatan olahraga, sepatu, dan perlengkapan fitness.',
            ],
            [
                'name'        => 'Buku & Alat Tulis',
                'description' => 'Buku pelajaran, novel, dan perlengkapan menulis.',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('✅ CategorySeeder: ' . count($categories) . ' kategori berhasil dibuat.');
    }
}
