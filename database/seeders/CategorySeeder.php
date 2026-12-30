<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Load the fixed expense categories.
     */
    public function run(): void
    {
        $categories = ['Food', 'Transportation', 'Education', 'Personal', 'Others'];

        foreach ($categories as $name) {
            // firstOrCreate = safe to run more than once (no duplicates)
            Category::firstOrCreate(['name' => $name]);
        }
    }
}