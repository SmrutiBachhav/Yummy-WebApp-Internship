<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Event::create([
            'name'=> 'Wedding Party',
            'price' => 25000.00,
            'description' => 'Complete wedding catering and decoration service.',
            'image' => 'img1'
        ]);
    }
}
