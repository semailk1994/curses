<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id', 'country', 'city', 'birth_date', 'occupation',
        'education', 'programming_experience', 'interests',
        'social_links', 'notification_settings',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'interests' => 'array',
            'social_links' => 'array',
            'notification_settings' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
