<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Profile;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds....
     */
    public function run(): void
    {
        Profile::create([
            'name' => 'Anthony Charles J. Saltat',
            'title' => 'Professional Video Editor',
            'bio' => 'I specialize in high-retention video editing for social media platforms such as TikTok, YouTube, and Instagram. I work with international clients and agencies to create engaging content that increases viewer retention and engagement.',
            'profile_image' => 'PICTURE.png'
        ]);
    }
}