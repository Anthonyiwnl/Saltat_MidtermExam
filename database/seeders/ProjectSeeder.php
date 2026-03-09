<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::create([
            'title' => 'Long-Form Content',
            'description' => 'Videos where it keeps viewers retention and hype to viewers.',
            'video_url' => 'https://www.vfx-anthony735.com/videos/challenge-videos',
            'thumbnail' => 'CHALLENGE CORRECT.png'
        ]);

        Project::create([
            'title' => 'Short-Form Content',
            'description' => 'Content made for marketing agencies or individuals on TikTok and YouTube Shorts.',
            'video_url' => 'https://www.vfx-anthony735.com/videos/tiktok-ads-edits-lifestyle',
            'thumbnail' => 'SHORTFORM.png'
        ]);

        Project::create([
            'title' => 'Gaming Content',
            'description' => 'Engaging gaming content with a target audience as kids.',
            'video_url' => 'https://www.vfx-anthony735.com/videos/gta-5-fivem-roleplay',
            'thumbnail' => 'GAMING.png'
        ]);

        Project::create([
            'title' => 'Documentary / Movies',
            'description' => 'Storytelling emotional / strong content.',
            'video_url' => 'https://www.youtube.com/playlist?list=PLPgjK34sSIIMtabpdNs7OqCigTnlzSrpB',
            'thumbnail' => 'DOCUMENTARY.jpg'
        ]);
    }
}
