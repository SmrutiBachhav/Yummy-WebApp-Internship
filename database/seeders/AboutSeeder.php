<?php

namespace Database\Seeders;

use App\Models\About;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        About::create([
            'img1' => '',
            'description' => 'Welcome to Grand Horizon Hotel, where luxury meets comfort in the heart of the city.',
            'features' => 'Good,Better,Best',
            'subDescription' => 'Enjoy elegant rooms, world-class dining, and exceptional hospitality for a memorable stay.',
            'bookContact' => '+91 9876543210',
            'video' =>  'hotel-tour.mp4'
        ]);
    }
}
