<?php

namespace Database\Seeders;

use App\Models\Technology;
use Illuminate\Database\Seeder;

class TechnologySeeder extends Seeder
{
    public function run(): void
    {
        $technologies = [
            ['name' => 'PHP', 'slug' => 'php', 'icon' => '🐘', 'color' => '#777BB4'],
            ['name' => 'Laravel', 'slug' => 'laravel', 'icon' => '🧙', 'color' => '#FF2D20'],
            ['name' => 'JavaScript', 'slug' => 'javascript', 'icon' => '⚡', 'color' => '#F7DF1E'],
            ['name' => 'React', 'slug' => 'react', 'icon' => '⚛️', 'color' => '#61DAFB'],
            ['name' => 'Vue.js', 'slug' => 'vuejs', 'icon' => '💚', 'color' => '#4FC08D'],
            ['name' => 'Node.js', 'slug' => 'nodejs', 'icon' => '💚', 'color' => '#339933'],
            ['name' => 'Python', 'slug' => 'python', 'icon' => '🐍', 'color' => '#3776AB'],
            ['name' => 'TypeScript', 'slug' => 'typescript', 'icon' => '📘', 'color' => '#3178C6'],
            ['name' => 'MySQL', 'slug' => 'mysql', 'icon' => '🗄️', 'color' => '#4479A1'],
            ['name' => 'PostgreSQL', 'slug' => 'postgresql', 'icon' => '🐘', 'color' => '#336791'],
            ['name' => 'Docker', 'slug' => 'docker', 'icon' => '🐳', 'color' => '#2496ED'],
            ['name' => 'Git', 'slug' => 'git', 'icon' => '🔀', 'color' => '#F05032'],
            ['name' => 'HTML/CSS', 'slug' => 'html-css', 'icon' => '🎨', 'color' => '#E34F26'],
            ['name' => 'Tailwind CSS', 'slug' => 'tailwind', 'icon' => '🌊', 'color' => '#06B6D4'],
            ['name' => 'Flutter', 'slug' => 'flutter', 'icon' => '📱', 'color' => '#02569B'],
            ['name' => 'Symfony', 'slug' => 'symfony', 'icon' => '🎵', 'color' => '#000000'],
            ['name' => 'C#', 'slug' => 'csharp', 'icon' => '🎯', 'color' => '#239120'],
        ];

        foreach ($technologies as $tech) {
            Technology::create($tech);
        }
    }
}
