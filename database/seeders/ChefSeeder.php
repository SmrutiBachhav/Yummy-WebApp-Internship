<?php

namespace Database\Seeders;

use App\Models\Chef;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChefSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Chef::create([
            'name'=> 'Walter White',
            'position' => 'Master Chef',
            'description' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Sint, iste. Nobis assumenda, dolore expedita eligendi sapiente minus rerum minima itaque eos laborum ea enim sit, cumque necessitatibus beatae cupiditate odit?',
            'image' => 'img1'
        ]);
    }
}
