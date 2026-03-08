<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Experience;

class ExperienceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
    {
        Experience::create([
            'company' => 'Professional Freelance Editor',
            'role' => 'Video Editor',
            'duration' => '2021 - present',
            'description' => 'Editing professional videos for creators that have a huge fanbase and reach.'
        ]);

        Experience::create([
            'company' => 'New Gen II Marketing',
            'role' => 'Freelance Editor',
            'duration' => '2024 - Present',
            'description' => '#1 Marketing agency in the Netherlands with me as their only editor.'
        ]);

        Experience::create([
            'company' => 'Building Bridges',
            'role' => 'Social Media Editor',
            'duration' => '2024 - 2026',
            'description' => 'Editing viral short-form content optimized for TikTok, Instagram Reels, and YouTube Shorts based on top rappers in the Netherlands / Belgium / France.'
        ]);
    }
}
