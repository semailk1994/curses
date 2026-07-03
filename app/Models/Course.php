<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Course extends Model
{
    protected $fillable = [
        'instructor_id', 'category_id', 'title', 'slug', 'description',
        'full_description', 'level', 'language', 'price',
        'subscription_required', 'duration', 'lessons_count',
        'students_count', 'rating', 'reviews_count', 'requirements',
        'what_you_will_learn', 'target_audience', 'featured_image',
        'featured', 'status', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'subscription_required' => 'boolean',
            'featured' => 'boolean',
            'requirements' => 'array',
            'what_you_will_learn' => 'array',
            'target_audience' => 'array',
            'published_at' => 'datetime',
            'rating' => 'decimal:2',
        ];
    }

    protected static function booted()
    {
        static::creating(function ($course) {
            if (empty($course->slug)) {
                $course->slug = Str::slug($course->title) . '-' . uniqid();
            }
        });
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function technologies()
    {
        return $this->belongsToMany(Technology::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('sort_order');
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'user_courses')
            ->withPivot(['status', 'progress', 'rating', 'review'])
            ->withTimestamps();
    }

    public function certificates()
    {
        return $this->hasMany(UserCertificate::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    public function scopeByLanguage($query, $language)
    {
        return $query->where('language', $language);
    }

    public function updateRating()
    {
        $this->rating = $this->students()
            ->wherePivotNotNull('rating')
            ->avg('rating') ?? 0;
        $this->reviews_count = $this->students()
            ->wherePivotNotNull('review')
            ->count();
        $this->save();
    }
}
