<?php

namespace Database\Seeders;

use App\Models\Home;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Home::create([
            'tagline'=>'Enjoy Your Healthy Delicious Food',
            'description'=>'Enjoy delicious, hygienic meals prepared by experienced chefs.',
            'image' => 'img1'
        ]);
    }
}
