<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->command->info('👤 Membuat user...');
        $users = User::factory(5)->create();

        $admin = User::factory()->create([
            'username' => 'admin',
            'email'    => 'admin@toko.com',
        ]);

        $users->push($admin);

        $this->command->info('👤 Membuat profile...');
        foreach ($users as $user) {
            Profile::create([
                'user_id'   => $user->id,
                'phone'     => '08' . fake()->numerify('#########'),
                'address'   => fake()->address(),
                'birthdate' => fake()->dateTimeBetween('-40 years', '-17 years')->format('Y-m-d'),
            ]);
        }

        $this->command->info('📦 Mengisi kategori...');
        $this->call(CategorySeeder::class);

        $this->command->info('🏷️  Mengisi tag...');
        $this->call(TagSeeder::class);

        $this->command->info('🛍️  Mengisi produk...');
        $this->call(ProductSeeder::class);

        $this->command->info('🧾 Mengisi order...');
        $this->call(OrderSeeder::class);

        $this->command->info('');
        $this->command->info('🎉 Semua seeder berhasil dijalankan!');
    }
}
