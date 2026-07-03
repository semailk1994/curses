<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'course_id', 'title', 'description', 'requirements',
        'deliverables', 'github_template',
    ];

    protected function casts(): array
    {
        return [
            'requirements' => 'array',
            'deliverables' => 'array',
        ];
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function submissions()
    {
        return $this->hasMany(ProjectSubmission::class);
    }
}
