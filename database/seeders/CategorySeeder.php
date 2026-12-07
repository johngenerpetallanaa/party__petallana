<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * Seeds ONLY the party-supply categories.
 * Products are NOT seeded: you upload all 100+ yourself through
 * the Add Product form, as the exam requires.
 */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Balloons',
            'Tableware',
            'Banners & Decorations',
            'Backdrops & Photo Props',
            'Cake Toppers & Candles',
            'Party Favors & Giveaways',
            'Costumes & Accessories',
            'Party Games',
            'Lights & Neon',
            'Gift Wrap & Bags',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
