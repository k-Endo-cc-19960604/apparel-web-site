<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoriesTableSeeder extends Seeder
{
    public function run(): void
    {
        Category::firstOrCreate(['name' => 'Tシャツ']);
        Category::firstOrCreate(['name' => 'パンツ']);
        Category::firstOrCreate(['name' => 'ジャケット']);
    }
}
