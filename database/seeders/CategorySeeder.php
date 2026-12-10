<?php

namespace Database\Seeders;
use App\Models\Category;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
        ['name' => 'Vêtements', 'description' => 'Robes, chemises, pantalons'],
        ['name' => 'Chaussures', 'description' => 'Baskets, sandales, bottes'],
        ['name' => 'Sacs & Accessoires', 'description' => 'Sacs à main, ceintures, bijoux'],
        ['name' => 'Électronique', 'description' => 'Téléphones, ordinateurs, TV'],
        ['name' => 'Beauté & Santé', 'description' => 'Maquillage, soins, parfums'],
    ];

    foreach ($categories as $cat) {
        \App\Models\Category::create($cat);
    }
    }
}
