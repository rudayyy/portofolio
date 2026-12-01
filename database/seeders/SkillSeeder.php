<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            ['name' => 'HTML / CSS',   'pct' => 88],
            ['name' => 'PHP / Laravel','pct' => 65],
            ['name' => 'JavaScript',   'pct' => 01],
            ['name' => 'MySQL',        'pct' => 70],
            ['name' => 'Python',       'pct' => 80],
            ['name' => 'Git / GitHub', 'pct' => 50],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}
