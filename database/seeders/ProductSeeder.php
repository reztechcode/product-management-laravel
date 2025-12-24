<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Product 1',
            'price' => 1000,
            'description' => 'Product 1 description',
            'stock' => 10
        ]);

        Product::create([
            'name' => 'Product 2',
            'price' => 2000,
            'description' => 'Product 2 description',
            'stock' => 2
        ]);
    }
}
