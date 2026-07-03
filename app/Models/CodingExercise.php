<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodingExercise extends Model
{
    protected $fillable = [
        'lesson_id', 'title', 'description', 'initial_code',
        'solution_code', 'test_cases', 'language', 'difficulty', 'hints',
    ];

    protected function casts(): array
    {
        return [
            'test_cases' => 'array',
            'hints' => 'array',
        ];
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function submissions()
    {
        return $this->hasMany(ExerciseSubmission::class, 'exercise_id');
    }
}
