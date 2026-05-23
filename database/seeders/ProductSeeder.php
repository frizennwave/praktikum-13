<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category_id' => 1,
                'name'        => 'Laptop ASUS VivoBook 15',
                'description' => 'Laptop ringan dengan prosesor Intel Core i5, RAM 8GB, SSD 512GB.',
                'price'       => 8_500_000,
                'stock'       => 15,
                'is_active'   => true,
                'image'       => 'asus_vivobook.jpeg',
            ],
            [
                'category_id' => 1,
                'name'        => 'Smartphone Samsung Galaxy A55',
                'description' => 'HP Android terbaru dengan kamera 50MP dan baterai 5000mAh.',
                'price'       => 4_299_000,
                'stock'       => 30,
                'is_active'   => true,
                'image'       => 'samsung_galaxy_a55.jpeg',
            ],
            [
                'category_id' => 1,
                'name'        => 'TWS Earbuds Xiaomi Redmi Buds 5',
                'description' => 'Earbuds true wireless dengan noise cancelling aktif.',
                'price'       => 349_000,
                'stock'       => 50,
                'is_active'   => true,
                'image'       => 'tws_earbuds_xiaomi.jpeg',
            ],
            [
                'category_id' => 1,
                'name'        => 'Monitor LG 24" Full HD',
                'description' => 'Monitor IPS 24 inci resolusi 1080p, refresh rate 75Hz.',
                'price'       => 2_150_000,
                'stock'       => 10,
                'is_active'   => true,
                'image'       => 'monitor_lg_24.jpeg',
            ],
            [
                'category_id' => 1,
                'name'        => 'Keyboard Mechanical Rexus',
                'description' => 'Keyboard gaming mechanical dengan RGB backlight.',
                'price'       => 450_000,
                'stock'       => 25,
                'is_active'   => true,
                'image'       => 'keyboard_mechanical_rexus.jpeg',
            ],
            [
                'category_id' => 2,
                'name'        => 'Kaos Polos Cotton Combed 30s',
                'description' => 'Kaos unisex berbahan katun combed 30s, nyaman dipakai harian.',
                'price'       => 75_000,
                'stock'       => 100,
                'is_active'   => true,
                'image'       => 'kaos_cotton_combed.jpg',
            ],
            [
                'category_id' => 2,
                'name'        => 'Celana Jeans Slim Fit',
                'description' => 'Celana jeans pria slim fit, bahan denim berkualitas.',
                'price'       => 199_000,
                'stock'       => 45,
                'is_active'   => true,
                'image'       => 'celana_jeans_slim_fit.jpeg',
            ],
            [
                'category_id' => 2,
                'name'        => 'Jaket Hoodie Fleece',
                'description' => 'Hoodie tebal berbahan fleece, cocok untuk cuaca dingin.',
                'price'       => 259_000,
                'stock'       => 60,
                'is_active'   => true,
                'image'       => 'jaket_hoodie.jpeg',
            ],
            [
                'category_id' => 2,
                'name'        => 'Dress Midi Wanita Batik',
                'description' => 'Dress midi motif batik modern, cocok untuk acara formal dan kasual.',
                'price'       => 185_000,
                'stock'       => 35,
                'is_active'   => true,
                'image'       => 'dress_midi_wanita.jpeg',
            ],
            [
                'category_id' => 3,
                'name'        => 'Kopi Arabika Gayo 250g',
                'description' => 'Kopi arabika premium dari Gayo, Aceh. Rasa fruity dan asam segar.',
                'price'       => 85_000,
                'stock'       => 80,
                'is_active'   => true,
                'image'       => 'kopi_arabika_gayo.jpeg',
            ],
            [
                'category_id' => 3,
                'name'        => 'Snack Keripik Tempe Original',
                'description' => 'Keripik tempe renyah tanpa pengawet, kemasan 200g.',
                'price'       => 22_000,
                'stock'       => 150,
                'is_active'   => true,
                'image'       => 'snack_kripik_tempe.jpeg',
            ],
            [
                'category_id' => 3,
                'name'        => 'Madu Hutan Asli 500ml',
                'description' => 'Madu hutan murni tanpa campuran, dipanen langsung dari petani.',
                'price'       => 120_000,
                'stock'       => 40,
                'is_active'   => true,
                'image'       => 'madu_hitam_asli.jpg',
            ],
            [
                'category_id' => 3,
                'name'        => 'Teh Herbal Jahe Merah',
                'description' => 'Teh herbal jahe merah instan, menghangatkan dan menyehatkan.',
                'price'       => 35_000,
                'stock'       => 0,
                'is_active'   => false,
                'image'       => 'herbal_tea.jpg',
            ],
            [
                'category_id' => 4,
                'name'        => 'Kursi Kerja Ergonomis',
                'description' => 'Kursi kantor ergonomis dengan sandaran punggung adjustable.',
                'price'       => 1_250_000,
                'stock'       => 8,
                'is_active'   => true,
                'image'       => 'kursi_kerja.jpeg',
            ],
            [
                'category_id' => 4,
                'name'        => 'Lampu Meja LED Dimmable',
                'description' => 'Lampu belajar LED dengan kecerahan yang bisa diatur.',
                'price'       => 175_000,
                'stock'       => 30,
                'is_active'   => true,
                'image'       => 'lampu_meja.jpeg',
            ],
            [
                'category_id' => 4,
                'name'        => 'Rak Buku Minimalis 5 Tingkat',
                'description' => 'Rak buku kayu minimalis, kapasitas besar, mudah dirakit.',
                'price'       => 495_000,
                'stock'       => 12,
                'is_active'   => true,
                'image'       => 'rak_buku.jpg',
            ],
            [
                'category_id' => 5,
                'name'        => 'Sepatu Running Nike Revolution 6',
                'description' => 'Sepatu lari ringan dengan sol karet anti-selip.',
                'price'       => 899_000,
                'stock'       => 20,
                'is_active'   => true,
                'image'       => 'sepatu_nike.jpeg',
            ],
            [
                'category_id' => 5,
                'name'        => 'Matras Yoga TPE 6mm',
                'description' => 'Matras yoga anti-selip berbahan TPE ramah lingkungan.',
                'price'       => 245_000,
                'stock'       => 18,
                'is_active'   => true,
                'image'       => 'matras_yoga.jpeg',
            ],
            [
                'category_id' => 5,
                'name'        => 'Dumbbell Set 5kg (Pasang)',
                'description' => 'Dumbbell besi berlapis karet, cocok untuk latihan di rumah.',
                'price'       => 135_000,
                'stock'       => 55,
                'is_active'   => true,
                'image'       => 'dumbbell.jpeg',
            ],
            [
                'category_id' => 6,
                'name'        => 'Buku Clean Code — Robert C. Martin',
                'description' => 'Panduan menulis kode yang bersih dan mudah dipahami.',
                'price'       => 145_000,
                'stock'       => 22,
                'is_active'   => true,
                'image'       => 'buku_clean_code.jpg',
            ],
            [
                'category_id' => 6,
                'name'        => 'Notebook Dotted A5 Leuchtturm1917',
                'description' => 'Buku catatan premium dengan kertas tebal 80gsm.',
                'price'       => 185_000,
                'stock'       => 33,
                'is_active'   => true,
                'image'       => 'notebook.jpeg',
            ],
            [
                'category_id' => 6,
                'name'        => 'Pulpen Gel Pilot G-2 (12 pcs)',
                'description' => 'Pulpen gel warna hitam, tinta halus dan tidak mudah habis.',
                'price'       => 78_000,
                'stock'       => 70,
                'is_active'   => true,
                'image'       => 'pulpen_gel.jpeg',
            ],
        ];

        foreach ($products as $data) {
            Product::create($data);
        }

        $allProducts = Product::all();
        $allTagIds   = Tag::pluck('id')->toArray();

        foreach ($allProducts as $product) {
            $randomTagIds = (array) array_rand(
                array_flip($allTagIds),
                rand(1, min(4, count($allTagIds)))
            );
            $product->tags()->sync($randomTagIds);
        }

        $promoTag = Tag::where('name', 'promo')->first();
        if ($promoTag) {
            $productsWithStock = Product::where('stock', '>', 0)->take(5)->get();
            foreach ($productsWithStock as $product) {
                $product->tags()->syncWithoutDetaching([$promoTag->id]);
            }
        }

        $this->command->info('✅ ProductSeeder: ' . count($products) . ' produk berhasil dibuat dengan tag random.');
    }
}
