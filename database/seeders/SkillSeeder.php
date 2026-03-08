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
            'skill_level' => 100
        ]);

        Skill::create([
            'skill_name' => 'After Effects',
            'skill_level' => 90
        ]);

        Skill::create([
            'skill_name' => 'Vegas Pro',
            'skill_level' => 80
        ]);
    }
}
