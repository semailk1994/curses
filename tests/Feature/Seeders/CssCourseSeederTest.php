<?php

namespace Tests\Feature\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CssCourseSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TechnologySeeder::class);
        $this->seed(\Database\Seeders\CssCourseSeeder::class);
    }

    public function test_creates_css_course(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();

        $this->assertNotNull($course);
        $this->assertEquals('CSS: Фундаментальный курс стилизации', $course->title);
        $this->assertEquals('beginner', $course->level);
        $this->assertEquals('0.00', $course->price);
        $this->assertTrue($course->featured);
        $this->assertEquals('published', $course->status);
    }

    public function test_css_course_has_lessons(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();
        $lessonsCount = Lesson::where('course_id', $course->id)->count();

        $this->assertGreaterThan(0, $lessonsCount);
    }

    public function test_css_course_has_text_and_quiz_lessons(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();

        $textCount = Lesson::where('course_id', $course->id)->where('type', 'text')->count();
        $quizCount = Lesson::where('course_id', $course->id)->where('type', 'quiz')->count();

        $this->assertGreaterThan(0, $textCount);
        $this->assertGreaterThan(0, $quizCount);
    }

    public function test_css_quizzes_have_questions(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();
        $quizIds = DB::table('quizzes')
            ->whereIn('lesson_id', Lesson::where('course_id', $course->id)->pluck('id'))
            ->pluck('id');

        foreach ($quizIds as $quizId) {
            $questionCount = DB::table('quiz_questions')->where('quiz_id', $quizId)->count();
            $this->assertGreaterThan(0, $questionCount, "Quiz {$quizId} should have questions");
        }
    }

    public function test_css_course_has_technology(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();

        $this->assertTrue($course->technologies->contains('slug', 'html-css'));
    }

    public function test_css_lessons_have_free_and_paid(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();

        $freeCount = Lesson::where('course_id', $course->id)->where('is_free', true)->count();
        $paidCount = Lesson::where('course_id', $course->id)->where('is_free', false)->count();

        $this->assertGreaterThan(0, $freeCount);
        $this->assertGreaterThan(0, $paidCount);
    }

    public function test_css_lesson_slugs_are_unique(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();
        $slugs = Lesson::where('course_id', $course->id)->pluck('slug')->toArray();

        $this->assertCount(count($slugs), array_unique($slugs));
    }

    public function test_course_belongs_to_instructor(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();

        $this->assertNotNull($course->instructor_id);
        $this->assertNotNull($course->instructor);
    }

    public function test_course_belongs_to_category(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();

        $this->assertNotNull($course->category_id);
        $this->assertNotNull($course->category);
    }

    public function test_lessons_have_valid_sort_order(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();
        $lessons = Lesson::where('course_id', $course->id)->orderBy('sort_order')->get();

        $sortOrders = $lessons->pluck('sort_order')->toArray();
        $this->assertEquals(range(0, count($sortOrders) - 1), $sortOrders);
    }

    public function test_text_lessons_have_content(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();
        $textLessons = Lesson::where('course_id', $course->id)->where('type', 'text')->get();

        foreach ($textLessons as $lesson) {
            $this->assertNotEmpty($lesson->content, "Text lesson '{$lesson->title}' should have content");
        }
    }

    public function test_course_has_requirements_and_learning(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();

        $requirements = $course->requirements;
        $whatYouWillLearn = $course->what_you_will_learn;

        // Model may cast these to arrays or return as JSON
        if (is_string($requirements)) {
            $requirements = json_decode($requirements, true);
        }
        if (is_string($whatYouWillLearn)) {
            $whatYouWillLearn = json_decode($whatYouWillLearn, true);
        }

        $this->assertIsArray($requirements);
        $this->assertNotEmpty($requirements);

        $this->assertIsArray($whatYouWillLearn);
        $this->assertNotEmpty($whatYouWillLearn);
    }

    public function test_quiz_questions_have_valid_options(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();
        $quizIds = DB::table('quizzes')
            ->whereIn('lesson_id', Lesson::where('course_id', $course->id)->where('type', 'quiz')->pluck('id'))
            ->pluck('id');

        foreach ($quizIds as $quizId) {
            $questions = DB::table('quiz_questions')->where('quiz_id', $quizId)->get();

            foreach ($questions as $q) {
                $options = json_decode($q->options, true);
                $this->assertIsArray($options);
                $this->assertGreaterThanOrEqual(2, count($options));
            }
        }
    }

    public function test_quiz_passing_score_is_valid(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();
        $quizzes = DB::table('quizzes')
            ->whereIn('lesson_id', Lesson::where('course_id', $course->id)->pluck('id'))
            ->get();

        foreach ($quizzes as $quiz) {
            $this->assertGreaterThan(0, $quiz->passing_score);
            $this->assertLessThanOrEqual(100, $quiz->passing_score);
        }
    }

    public function test_quiz_questions_have_xp_scores(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();
        $quizIds = DB::table('quizzes')
            ->whereIn('lesson_id', Lesson::where('course_id', $course->id)->where('type', 'quiz')->pluck('id'))
            ->pluck('id');

        foreach ($quizIds as $quizId) {
            $questions = DB::table('quiz_questions')->where('quiz_id', $quizId)->get();

            foreach ($questions as $q) {
                $this->assertGreaterThan(0, $q->score);
            }
        }
    }

    public function test_course_has_description(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();
        $this->assertNotEmpty($course->description);
    }

    public function test_lesson_titles_are_unique(): void
    {
        $course = Course::where('slug', 'css-ot-nulya-do-pro')->first();
        $titles = Lesson::where('course_id', $course->id)->pluck('title')->toArray();

        $this->assertCount(count($titles), array_unique($titles));
    }
}
