<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserXp extends Model
{
    protected $table = 'user_xp';

    protected $fillable = [
        'user_id', 'total_xp', 'level',
        'xp_to_next_level', 'title', 'rank_icon',
    ];

    protected function casts(): array
    {
        return [
            'total_xp' => 'integer',
            'level' => 'integer',
            'xp_to_next_level' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function addXp(int $userId, int $xp, string $source, ?string $description = null): self
    {
        $record = static::firstOrCreate(
            ['user_id' => $userId],
            ['total_xp' => 0, 'level' => 1, 'xp_to_next_level' => 100, 'title' => 'Новичок', 'rank_icon' => '🌱']
        );

        $record->increment('total_xp', $xp);

        XpLog::create([
            'user_id' => $userId,
            'source' => $source,
            'xp_amount' => $xp,
            'description' => $description,
        ]);

        while ($record->total_xp >= $record->xp_to_next_level) {
            $record->level++;
            $record->xp_to_next_level = $record->level * 100;
            $record->title = static::titleForLevel($record->level);
            $record->rank_icon = static::iconForLevel($record->level);
            $record->save();
        }

        return $record->fresh();
    }

    private static function titleForLevel(int $level): string
    {
        return match(true) {
            $level >= 50 => 'Мастер',
            $level >= 40 => 'Эксперт',
            $level >= 30 => 'Профессионал',
            $level >= 20 => 'Продвинутый',
            $level >= 10 => 'Опытный',
            $level >= 5 => 'Ученик',
            default => 'Новичок',
        };
    }

    private static function iconForLevel(int $level): string
    {
        return match(true) {
            $level >= 50 => '👑',
            $level >= 40 => '💎',
            $level >= 30 => '🏆',
            $level >= 20 => '⭐',
            $level >= 10 => '🔥',
            $level >= 5 => '📘',
            default => '🌱',
        };
    }
}
