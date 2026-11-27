<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $skills = [
            'PHP',
            'Laravel',
            'JavaScript',
            'React.js',
            'Next.js',
            'Node.js',
            'Express.js',
            'MySQL',
            'MongoDB',
            'HTML',
            'CSS',
            'Tailwind CSS',
            'Bootstrap',
            'WordPress',
            'UI Design',
            'Figma',
            'Adobe Photoshop',
            'SEO',
            'Content Writing',
            'Digital Marketing',
        ];

        foreach ($skills as $skill) {
            Skill::firstOrCreate(
                ['slug' => Str::slug($skill)],
                [
                    'name' => $skill,
                    'is_active' => true,
                ]
            );
        }
    }
}
