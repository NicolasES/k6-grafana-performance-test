<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [];
        for ($i = 1; $i <= 1000; $i++) {
            $products[] = [
                'name' => "Product $i",
                'price' => rand(1000, 50000), // Prices between 10.00 and 500.00
                'stock' => 1000000, // Massive stock for k6 load test
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach (array_chunk($products, 500) as $chunk) {
            DB::table('products')->insert($chunk);
        }
    }
}
