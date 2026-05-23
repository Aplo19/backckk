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
            'category_id' => 1,
            'name' => 'Laptop Gamer',
            'description' => 'Una laptop potente para todas tus necesidades.',
            'price' => 999.99,
        ]);

        Product::create([
            'category_id' => 2,
            'name' => 'Camiseta',
            'description' => 'Una camiseta cómoda y de alta calidad.',
            'price' => 19.99,
        ]);

        Product::create([
            'category_id' => 3,
            'name' => 'Sofá',
            'description' => 'Un sofá elegante y cómodo para tu sala de estar.',
            'price' => 499.99,
        ]);
    }
}
