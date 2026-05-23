<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'category_id' => 1,
            'name' => 'Laptop Gamer',
            'description' => 'Una laptop potente para todas tus necesidades.',
            'price' => 999.99,
            'stock' => 10,
        ]);

        Product::create([
            'category_id' => 2,
            'name' => 'Camiseta',
            'description' => 'Una camiseta comoda y de alta calidad.',
            'price' => 19.99,
            'stock' => 50,
        ]);

        Product::create([
            'category_id' => 3,
            'name' => 'Sofa',
            'description' => 'Un sofa elegante y comodo para tu sala de estar.',
            'price' => 499.99,
            'stock' => 5,
        ]);
    }
}
