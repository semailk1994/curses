<?php

namespace Tests\Feature\Seeders;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\UserSeeder::class);
    }

    public function test_creates_admin_user(): void
    {
        $admin = User::where('email', 'admin@devacademy.az')->first();

        $this->assertNotNull($admin);
        $this->assertEquals('Admin DevAcademy', $admin->name);
        $this->assertEquals('admin', $admin->role);
        $this->assertEquals('active', $admin->status);
        $this->assertTrue(Hash::check('password', $admin->password));
    }

    public function test_creates_two_instructors(): void
    {
        $instructors = User::where('role', 'instructor')->get();

        $this->assertCount(2, $instructors);
        $this->assertContains('instructor@devacademy.az', $instructors->pluck('email')->toArray());
        $this->assertContains('rustam@devacademy.az', $instructors->pluck('email')->toArray());
    }

    public function test_creates_six_students(): void
    {
        $students = User::where('role', 'student')->get();

        $this->assertCount(6, $students);

        $expectedEmails = [
            'ali@example.com',
            'leyla@example.com',
            'vusal@example.com',
            'aysel@example.com',
            'ruslan@example.com',
            'narmin@example.com',
        ];

        $this->assertEqualsCanonicalizing($expectedEmails, $students->pluck('email')->toArray());
    }

    public function test_creates_nine_users_total(): void
    {
        $this->assertEquals(9, User::count());
    }

    public function test_all_users_have_profiles(): void
    {
        $this->assertEquals(User::count(), UserProfile::count());
    }

    public function test_each_user_has_exactly_one_profile(): void
    {
        foreach (User::all() as $user) {
            $profileCount = UserProfile::where('user_id', $user->id)->count();
            $this->assertEquals(1, $profileCount, "User {$user->email} should have exactly one profile");
        }
    }

    public function test_instructors_have_bios(): void
    {
        $elchin = User::where('email', 'instructor@devacademy.az')->first();
        $rustam = User::where('email', 'rustam@devacademy.az')->first();

        $this->assertNotEmpty($elchin->bio);
        $this->assertNotEmpty($rustam->bio);
    }

    public function test_admin_has_no_bio(): void
    {
        $admin = User::where('email', 'admin@devacademy.az')->first();
        $this->assertEmpty($admin->bio);
    }

    public function test_all_emails_are_unique(): void
    {
        $emails = User::pluck('email')->toArray();
        $this->assertCount(count($emails), array_unique($emails));
    }

    public function test_passwords_are_hashed(): void
    {
        foreach (User::all() as $user) {
            $this->assertNotEquals('password', $user->password);
            $this->assertTrue(Hash::check('password', $user->password));
        }
    }

    public function test_roles_are_valid(): void
    {
        $validRoles = ['admin', 'instructor', 'student'];

        foreach (User::all() as $user) {
            $this->assertContains($user->role, $validRoles, "User {$user->email} has invalid role: {$user->role}");
        }
    }

    public function test_statuses_are_active(): void
    {
        User::all()->each(function ($user) {
            $this->assertEquals('active', $user->status, "User {$user->email} should be active");
        });
    }

    public function test_student_names_are_populated(): void
    {
        $expectedNames = [
            'Ali Mammadov',
            'Leyla Quliyeva',
            'Vusal Hasanov',
            'Aysel Rzayeva',
            'Ruslan Abdullayev',
            'Narmin Suleymanova',
        ];

        $studentNames = User::where('role', 'student')->pluck('name')->toArray();
        $this->assertEqualsCanonicalizing($expectedNames, $studentNames);
    }
}
