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
            'company' => 'Professional Editor',
            'role' => 'Video Editor',
            'duration' => '2021 - present',
            'description' => 'Editing professional videos for currently weekly 15+ creators that have a huge fanbase and reach.'
        ]);

        Experience::create([
            'company' => 'New Gen II Marketing',
            'role' => 'Video Editor',
            'duration' => '2024 - Present',
            'description' => '#1 Marketing agency in the Netherlands.'
        ]);

        Experience::create([
            'company' => 'Building Bridges',
            'role' => 'Video Editor',
            'duration' => '2024 - 2026',
            'description' => 'Editing viral short-form content optimized for TikTok, Instagram Reels, and YouTube Shorts based on top rappers in the Netherlands / Belgium / France.'
        ]);

        Experience::create([
            'company' => 'Freelance Editor',
            'role' => 'Video Editor',
            'duration' => '2016 - 2021',
            'description' => 'Editing small tasks and personal videos.'
        ]);
    }
}
