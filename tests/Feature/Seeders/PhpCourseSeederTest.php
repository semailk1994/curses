<?php

namespace Tests\Feature\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PhpCourseSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TechnologySeeder::class);
        $this->seed(\Database\Seeders\PhpCourseSeeder::class);
    }

    public function test_creates_php_course(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();

        $this->assertNotNull($course);
        $this->assertEquals('PHP: От нуля до PRO — ультимативный курс', $course->title);
        $this->assertEquals('beginner', $course->level);
        $this->assertEquals('0.00', $course->price);
        $this->assertEquals('published', $course->status);
    }

    public function test_php_course_has_fifty_plus_lessons(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();
        $lessonsCount = Lesson::where('course_id', $course->id)->count();

        $this->assertGreaterThanOrEqual(50, $lessonsCount);
    }

    public function test_php_course_has_both_text_and_quiz_lessons(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();

        $textCount = Lesson::where('course_id', $course->id)->where('type', 'text')->count();
        $quizCount = Lesson::where('course_id', $course->id)->where('type', 'quiz')->count();

        $this->assertGreaterThan(30, $textCount);
        $this->assertGreaterThan(5, $quizCount);
    }

    public function test_php_course_has_php_technology(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();
        $techSlugs = $course->technologies->pluck('slug')->toArray();

        $this->assertContains('php', $techSlugs);
    }

    public function test_php_course_lessons_count_is_updated(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();
        $actualCount = Lesson::where('course_id', $course->id)->count();

        $this->assertEquals($actualCount, $course->lessons_count);
    }

    public function test_php_course_duration_is_calculated(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();
        $lessonsCount = Lesson::where('course_id', $course->id)->count();

        $this->assertEquals($lessonsCount * 15, $course->duration);
    }

    public function test_php_quiz_questions_have_valid_options(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();
        $quizIds = DB::table('quizzes')
            ->whereIn('lesson_id', Lesson::where('course_id', $course->id)->where('type', 'quiz')->pluck('id'))
            ->pluck('id');

        foreach ($quizIds as $quizId) {
            $questions = DB::table('quiz_questions')->where('quiz_id', $quizId)->get();

            foreach ($questions as $q) {
                $options = json_decode($q->options, true);
                $this->assertIsArray($options);
                $this->assertGreaterThanOrEqual(2, count($options), 'Quiz question should have at least 2 options');

                $correctAnswer = json_decode($q->correct_answer, true);
                $this->assertNotNull($correctAnswer, 'Quiz question should have correct_answer');
            }
        }
    }

    public function test_php_lesson_slugs_are_unique(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();
        $slugs = Lesson::where('course_id', $course->id)->pluck('slug')->toArray();

        $this->assertCount(count($slugs), array_unique($slugs));
    }

    public function test_php_text_lessons_have_content(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();
        $textLessons = Lesson::where('course_id', $course->id)->where('type', 'text')->get();

        $textLessons->each(function ($lesson) {
            $this->assertNotEmpty($lesson->content, "Text lesson '{$lesson->title}' should have content");
            $this->assertGreaterThan(50, strlen($lesson->content),
                "Text lesson '{$lesson->title}' content should be substantive"
            );
        });
    }

    public function test_php_quiz_lessons_have_quizzes(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();
        $quizLessons = Lesson::where('course_id', $course->id)->where('type', 'quiz')->get();

        foreach ($quizLessons as $lesson) {
            $quiz = DB::table('quizzes')->where('lesson_id', $lesson->id)->first();
            $this->assertNotNull($quiz, "Quiz lesson '{$lesson->title}' should have a quiz record");
        }
    }

    public function test_php_course_has_full_description(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();

        $this->assertNotEmpty($course->full_description);
        $this->assertStringContainsString('PHP', $course->full_description);
    }

    public function test_php_course_belongs_to_instructor(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();

        $this->assertNotNull($course->instructor_id);
        $this->assertNotNull($course->instructor);
    }

    public function test_php_course_belongs_to_category(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();

        $this->assertNotNull($course->category_id);
        $this->assertNotNull($course->category);
    }

    public function test_php_lessons_have_sort_order(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();
        $lessons = Lesson::where('course_id', $course->id)->orderBy('sort_order')->get();

        $this->assertGreaterThan(0, $lessons->count());

        foreach ($lessons as $lesson) {
            $this->assertIsInt($lesson->sort_order);
        }
    }

    public function test_php_lesson_titles_are_unique(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();
        $titles = Lesson::where('course_id', $course->id)->pluck('title')->toArray();

        $this->assertCount(count($titles), array_unique($titles));
    }

    public function test_php_free_lessons_exist(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();
        $freeLessons = Lesson::where('course_id', $course->id)->where('is_free', true)->count();

        $this->assertGreaterThan(0, $freeLessons);
    }

    public function test_php_course_has_requirements(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();
        $requirements = json_decode($course->requirements, true);

        $this->assertIsArray($requirements);
        $this->assertNotEmpty($requirements);
    }

    public function test_php_course_has_what_you_will_learn(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();
        $whatYouWillLearn = json_decode($course->what_you_will_learn, true);

        $this->assertIsArray($whatYouWillLearn);
        $this->assertNotEmpty($whatYouWillLearn);
    }

    public function test_php_quiz_passing_score_is_valid(): void
    {
        $course = Course::where('slug', 'php-ot-nulya-do-pro')->first();
        $quizzes = DB::table('quizzes')
            ->whereIn('lesson_id', Lesson::where('course_id', $course->id)->pluck('id'))
            ->get();

        foreach ($quizzes as $quiz) {
            $this->assertGreaterThan(0, $quiz->passing_score);
            $this->assertLessThanOrEqual(100, $quiz->passing_score);
        }
    }
}
