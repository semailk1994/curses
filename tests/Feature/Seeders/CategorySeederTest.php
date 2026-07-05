<?php

namespace Tests\Feature\Seeders;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategorySeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\CategorySeeder::class);
    }

    public function test_creates_eight_categories(): void
    {
        $this->assertEquals(8, Category::count());
    }

    public function test_creates_expected_category_slugs(): void
    {
        $expectedSlugs = [
            'web-development',
            'mobile-development',
            'backend-development',
            'frontend-development',
            'data-science',
            'devops',
            'database',
            'ui-ux-design',
        ];

        $actualSlugs = Category::pluck('slug')->toArray();
        $this->assertEqualsCanonicalizing($expectedSlugs, $actualSlugs);
    }

    public function test_creates_expected_category_names(): void
    {
        $expectedNames = [
            'Veb Development',
            'Mobile Development',
            'Backend Development',
            'Frontend Development',
            'Data Science',
            'DevOps',
            'Database',
            'UI/UX Design',
        ];

        $actualNames = Category::pluck('name')->toArray();
        $this->assertEqualsCanonicalizing($expectedNames, $actualNames);
    }

    public function test_categories_have_required_fields(): void
    {
        Category::all()->each(function ($category) {
            $this->assertNotEmpty($category->slug, "Category '{$category->name}' should have a slug");
            $this->assertNotEmpty($category->icon, "Category '{$category->name}' should have an icon");
            $this->assertNotEmpty($category->color, "Category '{$category->name}' should have a color");
            $this->assertMatchesRegularExpression('/^#[0-9A-Fa-f]{6}$/', $category->color);
        });
    }

    public function test_slugs_are_unique(): void
    {
        $slugs = Category::pluck('slug')->toArray();
        $this->assertCount(count($slugs), array_unique($slugs));
    }

    public function test_all_categories_are_active_by_default(): void
    {
        Category::all()->each(function ($category) {
            $this->assertTrue($category->is_active, "Category '{$category->name}' should be active");
        });
    }

    public function test_parent_id_is_null_for_all(): void
    {
        Category::all()->each(function ($category) {
            $this->assertNull($category->parent_id, "Category '{$category->name}' should have no parent");
        });
    }

    public function test_categories_can_be_found_by_slug(): void
    {
        $this->assertNotNull(Category::where('slug', 'web-development')->first());
        $this->assertNotNull(Category::where('slug', 'data-science')->first());
        $this->assertNull(Category::where('slug', 'nonexistent')->first());
    }
}
