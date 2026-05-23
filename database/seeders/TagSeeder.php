<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            'promo',
            'bestseller',
            'new-arrival',
            'flash-sale',
            'limited',
            'premium',
            'bundle',
            'diskon',
            'free-ongkir',
            'ready-stock',
            'pre-order',
            'import',
        ];

        foreach ($tags as $name) {
            Tag::create(['name' => $name]);
        }

        $this->command->info('✅ TagSeeder: ' . count($tags) . ' tag berhasil dibuat.');
    }
}
