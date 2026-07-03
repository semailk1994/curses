<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCodeUse extends Model
{
    protected $table = 'promo_code_uses';

    protected $fillable = ['user_id', 'promo_code_id', 'payment_id', 'used_at'];

    protected function casts(): array
    {
        return [
            'used_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function promoCode()
    {
        return $this->belongsTo(PromoCode::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}
