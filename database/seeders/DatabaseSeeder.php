<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks to allow truncation
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Truncate tables in the correct order (to avoid foreign key conflicts)
        DB::table('order_lines')->truncate();
        DB::table('sales_orders')->truncate();
        DB::table('customers')->truncate();
        DB::table('products')->truncate();
        // Also truncate other tables if needed

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->call([
            UserSeeder::class,
            CustomerSeeder::class,
            ProductSeeder::class,
            SalesOrderSeeder::class,
        ]);
    }
}
