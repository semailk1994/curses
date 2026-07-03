<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'price', 'price_annual',
        'currency', 'features', 'max_courses', 'max_projects',
        'priority_support', 'certificate_access', 'sort_order',
        'is_active', 'stripe_price_id',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'price_annual' => 'decimal:2',
            'features' => 'array',
            'priority_support' => 'boolean',
            'certificate_access' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class, 'plan_id');
    }
}
