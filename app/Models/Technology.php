<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Technology extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'color'];

    protected static function booted()
    {
        static::creating(function ($tech) {
            if (empty($tech->slug)) {
                $tech->slug = Str::slug($tech->name);
            }
        });
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class);
    }
}
