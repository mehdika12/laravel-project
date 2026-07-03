<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Pro',
                'sku' => 'LP-001',
                'description' => 'High-performance laptop',
                'price' => 1299.99,
                'stock' => 25,
                'category' => 'Electronics',
            ],
            [
                'name' => 'Wireless Mouse',
                'sku' => 'WM-002',
                'description' => 'Ergonomic wireless mouse',
                'price' => 29.99,
                'stock' => 150,
                'category' => 'Accessories',
            ],
            [
                'name' => 'USB-C Hub',
                'sku' => 'UC-003',
                'description' => '7-in-1 USB-C hub',
                'price' => 49.99,
                'stock' => 80,
                'category' => 'Accessories',
            ],
            [
                'name' => 'Mechanical Keyboard',
                'sku' => 'MK-004',
                'description' => 'RGB mechanical keyboard',
                'price' => 89.99,
                'stock' => 45,
                'category' => 'Peripherals',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['sku' => $product['sku']], // match by sku
                $product // update if exists, create otherwise
            );
            Product::factory(10)->create();
        }
    }
}
