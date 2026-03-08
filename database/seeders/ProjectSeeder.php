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
            'video_url' => 'https://youtube.com/',
            'thumbnail' => 'tiktok_project.jpg'
        ]);

        Project::create([
            'title' => 'Short-Form Content',
            'description' => 'Content made for marketing agencies or individuals on TikTok and YouTube Shorts.',
            'video_url' => 'https://youtube.com/',
            'thumbnail' => 'youtube_doc.jpg'
        ]);

        Project::create([
            'title' => 'Gaming Content',
            'description' => 'Engaging gaming content with a target audience as kids.',
            'video_url' => 'https://youtube.com/',
            'thumbnail' => 'real_estate.jpg'
        ]);

        Project::create([
            'title' => 'Documentary / Movies',
            'description' => 'Storytelling emotional / strong content.',
            'video_url' => 'https://youtube.com/',
            'thumbnail' => 'podcast_clip.jpg'
        ]);
    }
}
