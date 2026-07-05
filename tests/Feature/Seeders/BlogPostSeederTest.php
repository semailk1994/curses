<?php

namespace Tests\Feature\Seeders;

use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogPostSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\BlogPostSeeder::class);
    }

    public function test_creates_three_blog_posts(): void
    {
        $this->assertEquals(3, BlogPost::count());
    }

    public function test_creates_expected_slugs(): void
    {
        $expectedSlugs = [
            'proqramlasdirmaya-yeni-baslayanlar-ucun-5-meslehet',
            'laravel-vs-react-hansini-secmeli',
            'kak-stat-full-stack-razrabotchikom-v-2026',
        ];

        $actualSlugs = BlogPost::pluck('slug')->toArray();
        $this->assertEqualsCanonicalizing($expectedSlugs, $actualSlugs);
    }

    public function test_all_posts_are_published(): void
    {
        BlogPost::all()->each(function ($post) {
            $this->assertEquals('published', $post->status);
        });
    }

    public function test_all_posts_have_published_at(): void
    {
        BlogPost::all()->each(function ($post) {
            $this->assertNotNull($post->published_at);
        });
    }

    public function test_posts_have_content(): void
    {
        BlogPost::all()->each(function ($post) {
            $this->assertNotEmpty($post->content);
        });
    }

    public function test_posts_have_excerpts(): void
    {
        BlogPost::all()->each(function ($post) {
            $this->assertNotEmpty($post->excerpt);
        });
    }

    public function test_posts_have_tags(): void
    {
        BlogPost::all()->each(function ($post) {
            $tags = json_decode($post->tags, true);
            $this->assertIsArray($tags);
            $this->assertNotEmpty($tags);
        });
    }

    public function test_posts_belong_to_authors(): void
    {
        BlogPost::all()->each(function ($post) {
            $this->assertNotNull($post->author_id);
            $author = User::find($post->author_id);
            $this->assertNotNull($author, "Post '{$post->title}' should have a valid author");
        });
    }

    public function test_author_ids_are_valid(): void
    {
        $authorIds = BlogPost::pluck('author_id')->unique()->toArray();

        foreach ($authorIds as $authorId) {
            $this->assertDatabaseHas('users', ['id' => $authorId]);
        }
    }

    public function test_slugs_are_unique(): void
    {
        $slugs = BlogPost::pluck('slug')->toArray();
        $this->assertCount(count($slugs), array_unique($slugs));
    }

    public function test_post_titles_are_not_empty(): void
    {
        BlogPost::all()->each(function ($post) {
            $this->assertNotEmpty($post->title);
        });
    }

    public function test_post_content_is_markdown(): void
    {
        BlogPost::all()->each(function ($post) {
            $this->assertStringContainsString('##', $post->content,
                "Post '{$post->title}' should contain markdown headers"
            );
        });
    }

    public function test_post_content_is_substantive(): void
    {
        BlogPost::all()->each(function ($post) {
            $this->assertGreaterThan(100, strlen($post->content),
                "Post '{$post->title}' should have substantive content (>100 chars)"
            );
        });
    }

    public function test_post_excerpts_are_shorter_than_content(): void
    {
        BlogPost::all()->each(function ($post) {
            $this->assertLessThan(strlen($post->content), strlen($post->excerpt),
                "Post excerpt should be shorter than full content"
            );
        });
    }

    public function test_author_ids_reference_existing_users(): void
    {
        BlogPost::all()->each(function ($post) {
            $this->assertDatabaseHas('users', ['id' => $post->author_id]);
        });
    }

    public function test_posts_use_both_languages(): void
    {
        $titles = BlogPost::pluck('title')->toArray();
        $hasAzerbaijani = false;
        $hasRussian = false;

        foreach ($titles as $title) {
            if (preg_match('/[əəııööüüççğğşş]/', mb_strtolower($title))) {
                $hasAzerbaijani = true;
            }
            if (preg_match('/[а-яА-Я]/', $title)) {
                $hasRussian = true;
            }
        }

        $this->assertTrue($hasAzerbaijani, 'Should have at least one Azerbaijani post');
        $this->assertTrue($hasRussian, 'Should have at least one Russian post');
    }

    public function test_post_slugs_match_url_pattern(): void
    {
        BlogPost::all()->each(function ($post) {
            $this->assertMatchesRegularExpression('/^[a-z0-9-]+$/', $post->slug,
                "Post slug '{$post->slug}' should be URL-friendly (lowercase, numbers, hyphens)"
            );
        });
    }
}
