<?php

namespace Database\Seeders;

use App\Models\Mainfeature;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MainfeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mainfeature::create([
            'feature'=>'Luxury That Fits Your Budget',
            'description'=>'Experience premium comfort and services at prices everyone can afford.'
        ]);
    }
}
