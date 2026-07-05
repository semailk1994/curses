<?php

namespace Tests\Feature\Seeders;

use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TechnologySeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\TechnologySeeder::class);
    }

    public function test_creates_fifteen_technologies(): void
    {
        $this->assertEquals(15, Technology::count());
    }

    public function test_creates_expected_technologies(): void
    {
        $expectedSlugs = [
            'php', 'laravel', 'javascript', 'react', 'vuejs',
            'nodejs', 'python', 'typescript', 'mysql', 'postgresql',
            'docker', 'git', 'html-css', 'tailwind', 'flutter',
        ];

        $actualSlugs = Technology::pluck('slug')->toArray();
        $this->assertEqualsCanonicalizing($expectedSlugs, $actualSlugs);
    }

    public function test_technologies_have_names(): void
    {
        Technology::all()->each(function ($tech) {
            $this->assertNotEmpty($tech->name);
        });
    }

    public function test_technologies_have_slugs(): void
    {
        Technology::all()->each(function ($tech) {
            $this->assertNotEmpty($tech->slug);
        });
    }

    public function test_technologies_have_icons(): void
    {
        Technology::all()->each(function ($tech) {
            $this->assertNotEmpty($tech->icon);
        });
    }

    public function test_technologies_have_colors(): void
    {
        Technology::all()->each(function ($tech) {
            $this->assertNotEmpty($tech->color);
            $this->assertMatchesRegularExpression('/^#[0-9A-Fa-f]{6}$/', $tech->color);
        });
    }

    public function test_slugs_are_unique(): void
    {
        $slugs = Technology::pluck('slug')->toArray();
        $this->assertCount(count($slugs), array_unique($slugs));
    }

    public function test_names_are_unique(): void
    {
        $names = Technology::pluck('name')->toArray();
        $this->assertCount(count($names), array_unique($names));
    }

    public function test_can_find_by_slug(): void
    {
        $php = Technology::where('slug', 'php')->first();
        $this->assertNotNull($php);
        $this->assertEquals('PHP', $php->name);
    }

    public function test_can_find_popular_frameworks(): void
    {
        $this->assertNotNull(Technology::where('slug', 'laravel')->first());
        $this->assertNotNull(Technology::where('slug', 'react')->first());
        $this->assertNotNull(Technology::where('slug', 'vuejs')->first());
        $this->assertNotNull(Technology::where('slug', 'nodejs')->first());
    }
}
