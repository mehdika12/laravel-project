<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\OrderLine;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\User;
use Illuminate\Database\Seeder;

class SalesOrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::all();
        $products = Product::all();
        $user = User::first();

        if ($customers->isEmpty() || $products->isEmpty() || ! $user) {
            $this->command->error('❌ Please seed customers, products, and users first.');

            return;
        }

        $statuses = ['draft', 'quotation', 'sales_order', 'cancelled'];

        for ($i = 1; $i <= 30; $i++) {
            $customer = $customers->random();
            $status = $statuses[array_rand($statuses)];
            // Random date in the last 30 days
            $createdAt = now()->subDays(rand(0, 30))->subHours(rand(0, 23))->subMinutes(rand(0, 59));

            $order = SalesOrder::create([
                'order_number' => 'S'.str_pad($i, 4, '0', STR_PAD_LEFT),
                'customer_id' => $customer->id,
                'user_id' => $user->id,
                'company' => 'My Company (San Francisco)',
                'total' => 0,
                'status' => $status,
                'notes' => fake()->optional()->sentence(),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // Add 2-5 order lines
            $orderTotal = 0;
            $numLines = rand(2, 5);

            for ($j = 0; $j < $numLines; $j++) {
                $product = $products->random();
                $qty = rand(1, 5);
                $unitPrice = $product->price ?? fake()->randomFloat(2, 10, 200);
                $subtotal = $qty * $unitPrice;
                $orderTotal += $subtotal;

                OrderLine::create([
                    'sales_order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'description' => fake()->optional()->sentence(),
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }

            // Update order total
            $order->update(['total' => $orderTotal]);
        }

        $this->command->info('✅ Sales orders seeded successfully!');
    }
}
