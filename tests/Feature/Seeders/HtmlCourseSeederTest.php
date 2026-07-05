<?php

namespace Tests\Feature\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class HtmlCourseSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TechnologySeeder::class);
        $this->seed(\Database\Seeders\HtmlCourseSeeder::class);
    }

    public function test_creates_html_course(): void
    {
        $course = Course::where('slug', 'html-ot-nulya-do-pro')->first();

        $this->assertNotNull($course);
        $this->assertEquals('HTML: Фундаментальный курс веб-разработки', $course->title);
        $this->assertEquals('beginner', $course->level);
        $this->assertEquals('ru', $course->language);
        $this->assertEquals('0.00', $course->price);
        $this->assertTrue($course->subscription_required);
        $this->assertTrue($course->featured);
        $this->assertEquals('published', $course->status);
    }

    public function test_html_course_has_lessons(): void
    {
        $course = Course::where('slug', 'html-ot-nulya-do-pro')->first();
        $lessonsCount = Lesson::where('course_id', $course->id)->count();

        $this->assertGreaterThan(0, $lessonsCount);
    }

    public function test_html_course_has_text_lessons(): void
    {
        $course = Course::where('slug', 'html-ot-nulya-do-pro')->first();
        $textLessons = Lesson::where('course_id', $course->id)->where('type', 'text')->get();

        $this->assertGreaterThan(0, $textLessons->count());

        $textLessons->each(function ($lesson) {
            $this->assertNotEmpty($lesson->content, "Text lesson '{$lesson->title}' should have content");
        });
    }

    public function test_html_course_has_quiz_lessons(): void
    {
        $course = Course::where('slug', 'html-ot-nulya-do-pro')->first();
        $quizLessons = Lesson::where('course_id', $course->id)->where('type', 'quiz')->get();

        $this->assertGreaterThan(0, $quizLessons->count());
    }

    public function test_quiz_lessons_have_quizzes(): void
    {
        $course = Course::where('slug', 'html-ot-nulya-do-pro')->first();
        $quizLessons = Lesson::where('course_id', $course->id)->where('type', 'quiz')->get();

        foreach ($quizLessons as $lesson) {
            $quiz = DB::table('quizzes')->where('lesson_id', $lesson->id)->first();
            $this->assertNotNull($quiz, "Quiz lesson '{$lesson->title}' should have a quiz record");
            $this->assertNotEmpty($quiz->title);
            $this->assertGreaterThan(0, $quiz->passing_score);
        }
    }

    public function test_quiz_questions_have_valid_structure(): void
    {
        $course = Course::where('slug', 'html-ot-nulya-do-pro')->first();
        $quizIds = DB::table('quizzes')
            ->whereIn('lesson_id', Lesson::where('course_id', $course->id)->pluck('id'))
            ->pluck('id');

        foreach ($quizIds as $quizId) {
            $questions = DB::table('quiz_questions')->where('quiz_id', $quizId)->get();

            $this->assertGreaterThan(0, $questions->count(), "Quiz {$quizId} should have questions");

            foreach ($questions as $q) {
                $this->assertNotEmpty($q->question);
                $this->assertNotEmpty($q->options);
                $this->assertNotNull($q->correct_answer);
                $this->assertGreaterThan(0, $q->score);
            }
        }
    }

    public function test_free_lessons_are_marked(): void
    {
        $course = Course::where('slug', 'html-ot-nulya-do-pro')->first();
        $freeLessons = Lesson::where('course_id', $course->id)->where('is_free', true)->get();

        $this->assertGreaterThan(0, $freeLessons->count(), 'Course should have at least one free lesson');
    }

    public function test_lessons_have_valid_sort_order(): void
    {
        $course = Course::where('slug', 'html-ot-nulya-do-pro')->first();
        $lessons = Lesson::where('course_id', $course->id)->orderBy('sort_order')->get();

        $sortOrders = $lessons->pluck('sort_order')->toArray();
        $this->assertEquals(range(0, count($sortOrders) - 1), $sortOrders,
            'Lesson sort_order should be sequential starting from 0'
        );
    }

    public function test_course_has_technology(): void
    {
        $course = Course::where('slug', 'html-ot-nulya-do-pro')->first();
        $technologies = $course->technologies;

        $this->assertGreaterThan(0, $technologies->count());
        $this->assertTrue($technologies->contains('slug', 'html-css'));
    }

    public function test_course_belongs_to_instructor(): void
    {
        $course = Course::where('slug', 'html-ot-nulya-do-pro')->first();

        $this->assertNotNull($course->instructor_id);
        $this->assertNotNull($course->instructor);
    }

    public function test_course_belongs_to_category(): void
    {
        $course = Course::where('slug', 'html-ot-nulya-do-pro')->first();

        $this->assertNotNull($course->category_id);
        $this->assertNotNull($course->category);
    }

    public function test_lesson_slugs_are_unique(): void
    {
        $course = Course::where('slug', 'html-ot-nulya-do-pro')->first();
        $slugs = Lesson::where('course_id', $course->id)->pluck('slug')->toArray();

        $this->assertCount(count($slugs), array_unique($slugs));
    }

    public function test_course_has_requirements_and_learning(): void
    {
        $course = Course::where('slug', 'html-ot-nulya-do-pro')->first();

        $requirements = is_array($course->requirements)
            ? $course->requirements
            : json_decode($course->requirements, true);

        $whatYouWillLearn = is_array($course->what_you_will_learn)
            ? $course->what_you_will_learn
            : json_decode($course->what_you_will_learn, true);

        $this->assertIsArray($requirements);
        $this->assertNotEmpty($requirements);

        $this->assertIsArray($whatYouWillLearn);
        $this->assertNotEmpty($whatYouWillLearn);
    }
}
