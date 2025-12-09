<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Produit 1',
            'price' => 10.50,
            'image' => null
        ]);

        Product::create([
            'name' => 'Produit 2',
            'price' => 25.00,
            'image' => 'image2.jpg'
        ]);
    }
}

