<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        SubscriptionPlan::create([
            'name' => 'Free',
            'slug' => 'free',
            'description' => 'Başlamaq üçün əlverişli seçim',
            'price' => 0,
            'currency' => 'AZN',
            'features' => json_encode([
                '5 pulsuz dərs',
                'Giriş səviyyəli kurslar',
                'İcma dəstəyi',
            ]),
            'max_courses' => 2,
            'max_projects' => 0,
            'sort_order' => 0,
            'is_active' => true,
        ]);

        SubscriptionPlan::create([
            'name' => 'Basic',
            'slug' => 'basic',
            'description' => 'Fərdi öyrənmə üçün ideal',
            'price' => 19.99,
            'price_annual' => 199.99,
            'currency' => 'AZN',
            'features' => json_encode([
                'Bütün kurslara giriş',
                'Praktiki məşğələlər',
                'Sertifikatlar',
                'Email dəstəyi',
            ]),
            'max_courses' => null,
            'max_projects' => 5,
            'priority_support' => false,
            'certificate_access' => true,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        SubscriptionPlan::create([
            'name' => 'Pro',
            'slug' => 'pro',
            'description' => 'Peşəkar inkişaf üçün tam paket',
            'price' => 39.99,
            'price_annual' => 399.99,
            'currency' => 'AZN',
            'features' => json_encode([
                'Bütün kurslara limitsiz giriş',
                'Kod redaktoru ilə canlı məşqlər',
                'Layihə əsaslı öyrənmə',
                'Sertifikatlar və CV əlavəsi',
                'Prioritet dəstək',
                'Şəxsi mentor',
            ]),
            'max_courses' => null,
            'max_projects' => null,
            'priority_support' => true,
            'certificate_access' => true,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        SubscriptionPlan::create([
            'name' => 'Premium',
            'slug' => 'premium',
            'description' => 'Karyeranızı sürətləndirin',
            'price' => 79.99,
            'price_annual' => 799.99,
            'currency' => 'AZN',
            'features' => json_encode([
                'Bütün Pro xüsusiyyətləri',
                'Canlı vebinarlar',
                'Korporativ layihələr',
                'Fərdi karyera məsləhətləri',
                'İş elanlarına ilk baxış',
                'GitHub sponsorluğu',
            ]),
            'max_courses' => null,
            'max_projects' => null,
            'priority_support' => true,
            'certificate_access' => true,
            'sort_order' => 3,
            'is_active' => true,
        ]);
    }
}
