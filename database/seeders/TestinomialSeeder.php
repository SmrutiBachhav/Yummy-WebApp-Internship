<?php

namespace Database\Seeders;

use App\Models\Testinomial;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestinomialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Testinomial::create([
            'author'=>'John Larson',
            'job' =>'Entrepreneur',
            'feedback' => 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Ducimus maxime, itaque temporibus nisi enim esse non libero dignissimos ad quam quos aliquam nihil voluptatibus ullam quasi asperiores optio recusandae! Aliquam.',
            'image'=>'img1'
        ]);
    }
}
