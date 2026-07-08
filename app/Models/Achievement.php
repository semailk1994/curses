<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'slug', 'title', 'description', 'icon',
        'type', 'xp_reward', 'required_value',
    ];

    protected function casts(): array
    {
        return [
            'xp_reward' => 'integer',
            'required_value' => 'integer',
        ];
    }
}
