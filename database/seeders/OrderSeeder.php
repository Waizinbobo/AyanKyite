<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use App\Models\Menu;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get a user
        $user = User::first();

        if (!$user) {
            $this->command->error('No users found. Please run UserSeeder first.');
            return;
        }

        // Get some menu items
        $menus = Menu::take(3)->get();

        if ($menus->isEmpty()) {
            $this->command->error('No menu items found. Please run DatabaseSeeder first.');
            return;
        }

        // Create sample orders
        for ($i = 1; $i <= 3; $i++) {
            $order = Order::create([
                'user_id' => $user->id,
                'total' => 0,
                'date' => now()->subDays($i),
            ]);

            $orderTotal = 0;

            // Create order details for each order
            foreach ($menus as $menu) {
                $quantity = rand(1, 3);
                $subtotal = $menu->price * $quantity;
                $orderTotal += $subtotal;

                OrderDetail::create([
                    'order_id' => $order->order_id,
                    'menu_id' => $menu->id,
                    'quantity' => $quantity,
                    'price' => $menu->price,
                    'subtotal' => $subtotal,
                    'notes' => 'Sample order note',
                ]);
            }

            // Update order total
            $order->update(['total' => $orderTotal]);
        }

        $this->command->info('Sample orders and order details created successfully!');
    }
}
