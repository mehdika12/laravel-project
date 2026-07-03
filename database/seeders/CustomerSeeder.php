<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Acme Corporation',
                'email' => 'info@agrolait.com',
                'phone' => '(603)-996-3829',
                'country' => 'United States',
                'activities' => '6★5 2 $17',  // dummy
                'rating' => 5,
                'orders_count' => 6,
                'revenue' => 1700.00,
            ],
            [
                'name' => 'OpenWood',
                'email' => 'ErikNFrench@armyspy.com',
                'phone' => '+352123456789',
                'country' => 'Liechtenstein',
                'activities' => '4 ★1 $1',
                'rating' => 4,
                'orders_count' => 1,
                'revenue' => 100.00,
            ],
            [
                'name' => 'Azure Interior',
                'email' => 'vauxoo@yourcompany.example.com',
                'phone' => '+581226810538',
                'country' => 'United States',
                'activities' => '2 3 ★2',
                'rating' => 2,
                'orders_count' => 3,
                'revenue' => 200.00,
            ],
            // Add more as needed or use factory
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        // Optionally create 50 random customers using factory
        Customer::factory()->count(50)->create();
    }
}
