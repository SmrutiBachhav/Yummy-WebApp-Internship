<?php

namespace Database\Seeders;

use App\Models\Dish;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DishSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Dish::create([
            'name'=>'Dosa',
            'category_id'=>2,
            'description'=>'Delicious South-Indian style Dosa',
            'price'=>45,
            'image'=>'img1',
        ]);
    }
}
