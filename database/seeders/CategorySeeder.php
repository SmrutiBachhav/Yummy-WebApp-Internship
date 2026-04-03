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
            ['name'=>'Starters'],
            ['name'=>'Breakfast'],
            ['name'=>'Lunch'],
            ['name'=>'Dinner'],
        ];

        collect($categories)->each(function($category) {
            Category::create($category);
        });
    }
}
