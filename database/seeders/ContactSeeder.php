<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Contact::create([
            'email' => 'edits@anthony735.com',
            'phone' => '+63 9267366070',
            'location' => 'Victorias City, Philippines',
            'website' => 'https://www.vfx-anthony735.com/'
        ]);
    }
}
