<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Lesson extends Model
{
    protected $fillable = [
        'course_id', 'title', 'slug', 'description', 'content',
        'video_url', 'video_duration', 'embed_code', 'type',
        'sort_order', 'is_free',
    ];

    protected function casts(): array
    {
        return [
            'is_free' => 'boolean',
        ];
    }

    protected static function booted()
    {
        static::creating(function ($lesson) {
            if (empty($lesson->slug)) {
                $lesson->slug = Str::slug($lesson->title) . '-' . uniqid();
            }
        });
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function resources()
    {
        return $this->hasMany(LessonResource::class);
    }

    public function quiz()
    {
        return $this->hasOne(Quiz::class);
    }

    public function exercises()
    {
        return $this->hasMany(CodingExercise::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_lessons')
            ->withPivot(['status', 'completed_at', 'time_spent', 'score'])
            ->withTimestamps();
    }

    public function nextLesson()
    {
        return Lesson::where('course_id', $this->course_id)
            ->where('sort_order', '>', $this->sort_order)
            ->orderBy('sort_order')
            ->first();
    }

    public function previousLesson()
    {
        return Lesson::where('course_id', $this->course_id)
            ->where('sort_order', '<', $this->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();
    }
}
