<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $users    = User::all();
        $products = Product::where('is_active', true)->get();

        if ($users->isEmpty()) {
            $this->command->warn('⚠️  Tidak ada user. Lewati OrderSeeder.');
            return;
        }

        $statuses    = ['pending', 'paid', 'shipped', 'done'];
        $orderCount  = 0;

        foreach ($users as $user) {
            $numOrders = rand(1, 3);

            for ($i = 0; $i < $numOrders; $i++) {
                $selectedProducts = $products->random(rand(1, min(4, $products->count())));

                $totalPrice = 0;
                $items      = [];

                foreach ($selectedProducts as $product) {
                    $qty        = rand(1, 5);
                    $price      = $product->price;
                    $totalPrice += $qty * $price;

                    $items[] = [
                        'product_id' => $product->id,
                        'quantity'   => $qty,
                        'price'      => $price,
                    ];
                }

                $order = Order::create([
                    'user_id'     => $user->id,
                    'total_price' => $totalPrice,
                    'status'      => $statuses[array_rand($statuses)],
                ]);

                foreach ($items as $item) {
                    OrderItem::create([
                        'order_id'   => $order->id,
                        'product_id' => $item['product_id'],
                        'quantity'   => $item['quantity'],
                        'price'      => $item['price'],
                    ]);
                }

                $orderCount++;
            }
        }

        $this->command->info('✅ OrderSeeder: ' . $orderCount . ' order berhasil dibuat.');
    }
}
