<?php

namespace Tests\Feature\Seeders;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AchievementSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\AchievementSeeder::class);
    }

    public function test_creates_all_achievements(): void
    {
        $this->assertGreaterThanOrEqual(26, DB::table('achievements')->count());
    }

    public function test_creates_level_achievements(): void
    {
        $levelAchievements = DB::table('achievements')->where('type', 'level')->get();

        $this->assertCount(5, $levelAchievements);

        $requiredValues = $levelAchievements->pluck('required_value')->sort()->values()->toArray();
        $this->assertEquals([5, 10, 20, 30, 50], $requiredValues);
    }

    public function test_creates_quiz_achievements(): void
    {
        $quizAchievements = DB::table('achievements')
            ->whereIn('type', ['quiz_complete', 'quiz_perfect'])
            ->get();

        $this->assertCount(5, $quizAchievements);
    }

    public function test_creates_course_achievements(): void
    {
        $courseAchievements = DB::table('achievements')->where('type', 'course_complete')->get();

        $this->assertGreaterThanOrEqual(6, $courseAchievements->count());
    }

    public function test_creates_streak_achievements(): void
    {
        $streakAchievements = DB::table('achievements')->where('type', 'streak')->get();

        $this->assertCount(3, $streakAchievements);

        $requiredValues = $streakAchievements->pluck('required_value')->sort()->values()->toArray();
        $this->assertEquals([3, 7, 30], $requiredValues);
    }

    public function test_creates_speed_achievement(): void
    {
        $speedAchievement = DB::table('achievements')->where('type', 'speed')->first();

        $this->assertNotNull($speedAchievement);
        $this->assertEquals(120, $speedAchievement->required_value);
    }

    public function test_creates_xp_achievements(): void
    {
        $xpAchievements = DB::table('achievements')->where('type', 'xp')->get();

        $this->assertCount(3, $xpAchievements);

        $requiredValues = $xpAchievements->pluck('required_value')->sort()->values()->toArray();
        $this->assertEquals([100, 1000, 5000], $requiredValues);
    }

    public function test_creates_special_achievements(): void
    {
        $specialAchievements = DB::table('achievements')->where('type', 'special')->get();

        $this->assertCount(2, $specialAchievements);

        $slugs = $specialAchievements->pluck('slug')->toArray();
        $this->assertContains('night-owl', $slugs);
        $this->assertContains('early-bird', $slugs);
    }

    public function test_all_achievements_have_required_fields(): void
    {
        $achievements = DB::table('achievements')->get();

        foreach ($achievements as $achievement) {
            $this->assertNotEmpty($achievement->slug, 'Achievement should have a slug');
            $this->assertNotEmpty($achievement->title, 'Achievement should have a title');
            $this->assertNotEmpty($achievement->icon, 'Achievement should have an icon');
            $this->assertGreaterThan(0, $achievement->xp_reward, "Achievement '{$achievement->slug}' should have xp_reward > 0");
        }
    }

    public function test_slugs_are_unique(): void
    {
        $slugs = DB::table('achievements')->pluck('slug')->toArray();
        $this->assertCount(count($slugs), array_unique($slugs));
    }

    public function test_uses_update_or_insert(): void
    {
        $countBefore = DB::table('achievements')->count();
        $this->seed(\Database\Seeders\AchievementSeeder::class);
        $countAfter = DB::table('achievements')->count();

        $this->assertEquals($countBefore, $countAfter,
            'AchievementSeeder uses updateOrInsert, so running twice should not create duplicates'
        );
    }

    public function test_has_timestamps(): void
    {
        $achievements = DB::table('achievements')->get();

        foreach ($achievements as $achievement) {
            $this->assertNotNull($achievement->created_at);
            $this->assertNotNull($achievement->updated_at);
        }
    }

    public function test_specific_achievements_exist(): void
    {
        $expectedSlugs = [
            'level-5', 'level-10', 'level-20', 'level-30', 'level-50',
            'quiz-master', 'first-quiz', 'quiz-10', 'quiz-50',
            'first-course', 'course-complete', 'three-courses', 'all-courses',
            'streak-3', 'streak-7', 'streak-30',
            'speed-demon',
            'xp-100', 'xp-1000', 'xp-5000',
            'night-owl', 'early-bird',
            'html-hero', 'css-wizard', 'php-ninja', 'js-master',
            'full-stack', 'perfectionist',
        ];

        foreach ($expectedSlugs as $slug) {
            $this->assertDatabaseHas('achievements', ['slug' => $slug]);
        }
    }

    public function test_level_achievements_have_progressive_xp(): void
    {
        $levels = DB::table('achievements')
            ->where('type', 'level')
            ->orderBy('required_value')
            ->get();

        $xpRewards = $levels->pluck('xp_reward')->toArray();
        for ($i = 1; $i < count($xpRewards); $i++) {
            $this->assertGreaterThan($xpRewards[$i - 1], $xpRewards[$i],
                'Level achievements should have progressively higher XP rewards'
            );
        }
    }
}
