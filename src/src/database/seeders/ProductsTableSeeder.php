<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductsTableSeeder extends Seeder
{
    public function run(): void
    {
        $tshirt = Category::where('name', 'Tシャツ')->first();
        $pants = Category::where('name', 'パンツ')->first();
        $jacket = Category::where('name', 'ジャケット')->first();

        Product::firstOrCreate([
            'name' => 'ベーシックTシャツ',
            'description' => 'シンプルで着回しやすいTシャツ',
            'category' => $tshirt->name,
            'price' => 4000,
            'stock_quantity' => 50,
            'image_path' => 'images/tshirt.jpg',
        ]);

        Product::firstOrCreate([
            'name' => 'デニムパンツ',
            'description' => '定番のストレートデニム',
            'category' => $pants->name,
            'price' => 7000,
            'stock_quantity' => 30,
            'image_path' => 'images/pants.jpg',
        ]);

        Product::firstOrCreate([
            'name' => 'レザージャケット',
            'description' => '高級感のあるレザージャケット',
            'category' => $jacket->name,
            'price' => 15000,
            'stock_quantity' => 10,
            'image_path' => 'images/jacket.jpg',
        ]);
    }
}
