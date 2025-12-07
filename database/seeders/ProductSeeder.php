<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'iPhone 14',
                'category_id' => 1,
                'price' => 125000,
                'description' => 'Latest Apple smartphone with A15 chip.',
            ],
            [
                'name' => 'Samsung Galaxy S23',
                'category_id' => 1,
                'price' => 110000,
                'description' => 'Flagship Samsung phone with AMOLED display.',
            ],
            [
                'name' => 'Sony Headphones',
                'category_id' => 2,
                'price' => 15000,
                'description' => 'Noise-cancelling over-ear headphones.',
            ],
            [
                'name' => 'Dell Laptop',
                'category_id' => 3,
                'price' => 85000,
                'description' => 'Dell laptop suitable for office and programming.',
            ],
        ];

        DB::table('products')->insert($products);
    }
}
