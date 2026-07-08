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
            // DevOps technologies
            ['name' => 'Kubernetes', 'slug' => 'kubernetes', 'icon' => '☸️', 'color' => '#326CE5'],
            ['name' => 'Terraform', 'slug' => 'terraform', 'icon' => '🏗️', 'color' => '#7B42BC'],
            ['name' => 'Ansible', 'slug' => 'ansible', 'icon' => '📜', 'color' => '#EE0000'],
            ['name' => 'AWS', 'slug' => 'aws', 'icon' => '☁️', 'color' => '#FF9900'],
            ['name' => 'GitLab', 'slug' => 'gitlab', 'icon' => '🦊', 'color' => '#FCA121'],
            ['name' => 'Helm', 'slug' => 'helm', 'icon' => '⛵', 'color' => '#0F1689'],
            ['name' => 'Prometheus', 'slug' => 'prometheus', 'icon' => '📊', 'color' => '#E6522C'],
            ['name' => 'Grafana', 'slug' => 'grafana', 'icon' => '📈', 'color' => '#F46800'],
            ['name' => 'Jenkins', 'slug' => 'jenkins', 'icon' => '🔧', 'color' => '#D24939'],
            ['name' => 'GitHub Actions', 'slug' => 'github-actions', 'icon' => '⚡', 'color' => '#2088FF'],
            ['name' => 'Linux', 'slug' => 'linux', 'icon' => '🐧', 'color' => '#FCC624'],
            ['name' => 'Nginx', 'slug' => 'nginx', 'icon' => '🌐', 'color' => '#009639'],
            ['name' => 'Redis', 'slug' => 'redis', 'icon' => '🔴', 'color' => '#DC382D'],
            // Mobile technologies
            ['name' => 'React Native', 'slug' => 'react-native', 'icon' => '📱', 'color' => '#61DAFB'],
            ['name' => 'Kotlin', 'slug' => 'kotlin', 'icon' => '🟣', 'color' => '#7F52FF'],
            ['name' => 'Swift', 'slug' => 'swift', 'icon' => '🟠', 'color' => '#F05138'],
            ['name' => 'Firebase', 'slug' => 'firebase', 'icon' => '🔥', 'color' => '#FFCA28'],
            ['name' => 'Expo', 'slug' => 'expo', 'icon' => '📦', 'color' => '#000020'],
            ['name' => 'Android', 'slug' => 'android', 'icon' => '🤖', 'color' => '#3DDC84'],
            ['name' => 'iOS', 'slug' => 'ios', 'icon' => '🍎', 'color' => '#000000'],
            ['name' => 'Rust', 'slug' => 'rust', 'icon' => '🦀', 'color' => '#DEA584'],
            ['name' => 'WebAssembly', 'slug' => 'wasm', 'icon' => '🌐', 'color' => '#654FF0'],
            ['name' => 'SQLite', 'slug' => 'sqlite', 'icon' => '🗃️', 'color' => '#003B57'],
            ['name' => 'Java', 'slug' => 'java', 'icon' => '☕', 'color' => '#ED8B00'],
        ];

        foreach ($technologies as $tech) {
            Technology::firstOrCreate(
                ['slug' => $tech['slug']],
                $tech
            );
        }
    }
}
