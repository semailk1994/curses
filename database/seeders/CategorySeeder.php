<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Veb Development', 'slug' => 'web-development', 'icon' => '🌐', 'color' => '#6366F1'],
            ['name' => 'Mobile Development', 'slug' => 'mobile-development', 'icon' => '📱', 'color' => '#8B5CF6'],
            ['name' => 'Backend Development', 'slug' => 'backend-development', 'icon' => '⚙️', 'color' => '#10B981'],
            ['name' => 'Frontend Development', 'slug' => 'frontend-development', 'icon' => '🎨', 'color' => '#F59E0B'],
            ['name' => 'Data Science', 'slug' => 'data-science', 'icon' => '📊', 'color' => '#3B82F6'],
            ['name' => 'DevOps', 'slug' => 'devops', 'icon' => '🛠️', 'color' => '#EF4444'],
            ['name' => 'Database', 'slug' => 'database', 'icon' => '🗄️', 'color' => '#22D3EE'],
            ['name' => 'UI/UX Design', 'slug' => 'ui-ux-design', 'icon' => '✏️', 'color' => '#EC4899'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
