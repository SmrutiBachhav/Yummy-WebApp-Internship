<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Contact::create([
            'address' => 'Nashik, Maharashtra, India',
            'contact' => '+91 9876543210',
            'email' => 'contact@example.com',
            'timings' => 'MON-SAT 9:00 AM - 6:00 PM',
        ]);
    }
}
