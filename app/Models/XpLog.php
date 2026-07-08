<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class XpLog extends Model
{
    protected $table = 'xp_log';

    protected $fillable = [
        'user_id', 'source', 'xp_amount', 'description',
    ];

    protected function casts(): array
    {
        return [
            'xp_amount' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
