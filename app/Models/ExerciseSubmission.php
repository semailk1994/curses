<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExerciseSubmission extends Model
{
    protected $fillable = [
        'user_id', 'exercise_id', 'code', 'status',
        'score', 'feedback', 'test_results', 'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'test_results' => 'array',
            'submitted_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function exercise()
    {
        return $this->belongsTo(CodingExercise::class, 'exercise_id');
    }
}
