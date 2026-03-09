<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Skill::create([
            'skill_name' => 'Adobe Premiere',
            'description' => 'Professional video editing software.',
            'image' => 'premiere.png'
        ]);

        Skill::create([
            'skill_name' => 'After Effects',
            'description' => 'Motion graphics, animations, and visual effects.',
            'image' => 'aftereffects.png'
        ]);

        Skill::create([
            'skill_name' => 'Vegas Pro',
            'description' => 'Additional software for advanced video editing and timeline control.',
            'image' => 'vegas.png'
        ]);

        Skill::create([
            'skill_name' => 'Dutch',
            'description' => 'Fluent communication for European clients.',
            'image' => 'dutch.png'
        ]);

        Skill::create([
            'skill_name' => 'English',
            'description' => 'Professional communication and content creation.',
            'image' => 'english.png'
        ]);

        Skill::create([
            'skill_name' => 'Tagalog',
            'description' => 'Native language for local collaboration.',
            'image' => 'tagalog.png'
        ]);
    }
}
