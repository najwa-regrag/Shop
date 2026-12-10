<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Product::query()->delete();
      $products = [
    // Vêtements (ID = 3)
    ['name' => 'Robe Femme Élégante', 'price' => 570, 'category_id' => 3, 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=400&q=80'],
    ['name' => 'Robe Midi Moulante', 'price' => 469, 'category_id' => 3, 'image' => 'https://images.unsplash.com/photo-1585487000160-6ebcfceb0d03?w=400&q=80'],
    ['name' => 'Robe T-shirt Coton', 'price' => 415, 'category_id' => 3, 'image' => 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=400&q=80'],
    // Chaussures (ID = 4)
    ['name' => 'Baskets Sport', 'price' => 450, 'category_id' => 4, 'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&q=80'],
    ['name' => 'Sandales Été', 'price' => 250, 'category_id' => 4, 'image' => 'https://images.unsplash.com/photo-1603487742131-4160ec999306?w=400&q=80'],
    ['name' => 'Bottes Cuir', 'price' => 800, 'category_id' => 4, 'image' => 'https://images.unsplash.com/photo-1608256246200-53e635b5b65f?w=400&q=80'],

    // Sacs & Accessoires (ID = 5)
    ['name' => 'Sac à Main Cuir', 'price' => 299, 'category_id' => 5, 'image' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=400&q=80'],
    ['name' => 'Sac Bandoulière', 'price' => 199, 'category_id' => 5, 'image' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=400&q=80'],

    // Électronique (ID = 6) - HADOU GHADI YKHEDMO
    ['name' => 'iPhone 15', 'price' => 12000, 'category_id' => 6, 'image' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=400&q=80'],
    ['name' => 'Samsung S24', 'price' => 9000, 'category_id' => 6, 'image' => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?w=400&q=80'],
    ['name' => 'MacBook Pro', 'price' => 20000, 'category_id' => 6, 'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=400&q=80'],

    // Beauté & Santé (ID = 7)
    ['name' => 'Parfum Femme', 'price' => 350, 'category_id' => 7, 'image' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=400&q=80'],
    ['name' => 'Rouge à Lèvres', 'price' => 120, 'category_id' => 7, 'image' => 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?w=400&q=80'],
];

    foreach ($products as $product) {
        \App\Models\Product::create($product);
    }
    }
}
