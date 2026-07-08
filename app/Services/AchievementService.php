<?php

namespace App\Services;

use App\Models\Achievement;
use App\Models\User;
use App\Models\UserAchievement;
use App\Models\UserXp;

class AchievementService
{
    private int $xpPerLesson = 10;
    private int $xpPerCourse = 100;

    public function onLessonCompleted(User $user): array
    {
        $earned = [];

        UserXp::addXp($user->id, $this->xpPerLesson, 'lesson_complete', '+10 XP за прохождение урока');

        $totalLessons = $user->lessons()->wherePivot('status', 'completed')->count();
        $earned = array_merge($earned, $this->grantByType($user, 'lesson_complete', $totalLessons));

        $completedCourses = $user->courses()->wherePivot('status', 'completed')->count();
        $earned = array_merge($earned, $this->grantByType($user, 'course_complete', $completedCourses));

        $totalXp = UserXp::where('user_id', $user->id)->value('total_xp') ?? 0;
        $earned = array_merge($earned, $this->grantByType($user, 'xp', $totalXp));

        $totalQuizzes = $user->quizAttempts()->where('passed', true)->count();
        $earned = array_merge($earned, $this->grantByType($user, 'quiz_complete', $totalQuizzes));

        $perfectQuizzes = $user->quizAttempts()->where('passed', true)->where('score', 100)->count();
        $earned = array_merge($earned, $this->grantByType($user, 'quiz_perfect', $perfectQuizzes));

        return $earned;
    }

    public function onCourseCompleted(User $user): array
    {
        $earned = [];

        UserXp::addXp($user->id, $this->xpPerCourse, 'course_complete', '+100 XP за завершение курса');

        $completedCourses = $user->courses()->wherePivot('status', 'completed')->count();
        $earned = array_merge($earned, $this->grantByType($user, 'course_complete', $completedCourses));

        $totalXp = UserXp::where('user_id', $user->id)->value('total_xp') ?? 0;
        $earned = array_merge($earned, $this->grantByType($user, 'xp', $totalXp));

        return $earned;
    }

    private function grantByType(User $user, string $type, int $currentValue): array
    {
        $catalog = Achievement::where('type', $type)
            ->whereNotNull('required_value')
            ->orderBy('required_value')
            ->get();

        $earned = [];
        $existingTypes = $user->achievements()->pluck('achievement_type')->toArray();

        foreach ($catalog as $achievement) {
            $compositeKey = "{$type}_{$achievement->required_value}";
            if (in_array($compositeKey, $existingTypes)) {
                continue;
            }

            if ($currentValue >= $achievement->required_value) {
                UserAchievement::create([
                    'user_id' => $user->id,
                    'achievement_type' => $compositeKey,
                    'title' => $achievement->title,
                    'description' => $achievement->description,
                    'icon' => $achievement->icon,
                    'earned_at' => now(),
                ]);

                if ($achievement->xp_reward > 0) {
                    UserXp::addXp($user->id, $achievement->xp_reward, 'achievement', "Достижение: {$achievement->title}");
                }

                $earned[] = $achievement;
            }
        }

        return $earned;
    }

    public function grantFirstAchievement(User $user): void
    {
        $existing = $user->achievements()->where('achievement_type', 'first_lesson')->exists();
        if (!$existing) {
            UserAchievement::create([
                'user_id' => $user->id,
                'achievement_type' => 'first_lesson',
                'title' => 'Первый шаг',
                'description' => 'Завершите свой первый урок',
                'icon' => '🎯',
                'earned_at' => now(),
            ]);
            UserXp::addXp($user->id, 5, 'achievement', 'Достижение: Первый шаг');
        }
    }
}
