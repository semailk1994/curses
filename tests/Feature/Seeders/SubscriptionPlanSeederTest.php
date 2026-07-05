<?php

namespace Tests\Feature\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionPlanSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\SubscriptionPlanSeeder::class);
    }

    public function test_creates_four_plans(): void
    {
        $this->assertEquals(4, SubscriptionPlan::count());
    }

    public function test_creates_free_plan(): void
    {
        $free = SubscriptionPlan::where('slug', 'free')->first();

        $this->assertNotNull($free);
        $this->assertEquals('Free', $free->name);
        $this->assertEquals(0, $free->price);
        $this->assertEquals('AZN', $free->currency);
        $this->assertEquals(2, $free->max_courses);
        $this->assertEquals(0, $free->max_projects);
        $this->assertTrue($free->is_active);
    }

    public function test_creates_basic_plan(): void
    {
        $basic = SubscriptionPlan::where('slug', 'basic')->first();

        $this->assertNotNull($basic);
        $this->assertEquals('Basic', $basic->name);
        $this->assertEquals(19.99, $basic->price);
        $this->assertEquals(199.99, $basic->price_annual);
        $this->assertNull($basic->max_courses);
        $this->assertEquals(5, $basic->max_projects);
        $this->assertFalse($basic->priority_support);
        $this->assertTrue($basic->certificate_access);
    }

    public function test_creates_pro_plan(): void
    {
        $pro = SubscriptionPlan::where('slug', 'pro')->first();

        $this->assertNotNull($pro);
        $this->assertEquals('Pro', $pro->name);
        $this->assertEquals(39.99, $pro->price);
        $this->assertEquals(399.99, $pro->price_annual);
        $this->assertNull($pro->max_courses);
        $this->assertNull($pro->max_projects);
        $this->assertTrue($pro->priority_support);
        $this->assertTrue($pro->certificate_access);
    }

    public function test_creates_premium_plan(): void
    {
        $premium = SubscriptionPlan::where('slug', 'premium')->first();

        $this->assertNotNull($premium);
        $this->assertEquals('Premium', $premium->name);
        $this->assertEquals(79.99, $premium->price);
        $this->assertEquals(799.99, $premium->price_annual);
        $this->assertTrue($premium->priority_support);
        $this->assertTrue($premium->certificate_access);
    }

    public function test_slugs_are_unique(): void
    {
        $slugs = SubscriptionPlan::pluck('slug')->toArray();
        $this->assertCount(count($slugs), array_unique($slugs));
    }

    public function test_all_plans_are_active(): void
    {
        SubscriptionPlan::all()->each(function ($plan) {
            $this->assertTrue($plan->is_active, "Plan '{$plan->name}' should be active");
        });
    }

    public function test_plans_have_features_as_json(): void
    {
        SubscriptionPlan::all()->each(function ($plan) {
            $features = json_decode($plan->features, true);
            $this->assertIsArray($features, "Plan '{$plan->name}' should have features as JSON array");
            $this->assertNotEmpty($features, "Plan '{$plan->name}' should have at least one feature");
        });
    }

    public function test_price_increases_with_plan_tier(): void
    {
        $free = SubscriptionPlan::where('slug', 'free')->first();
        $basic = SubscriptionPlan::where('slug', 'basic')->first();
        $pro = SubscriptionPlan::where('slug', 'pro')->first();
        $premium = SubscriptionPlan::where('slug', 'premium')->first();

        $this->assertLessThan($basic->price, $free->price);
        $this->assertLessThan($pro->price, $basic->price);
        $this->assertLessThan($premium->price, $pro->price);
    }

    public function test_annual_price_is_cheaper_per_month(): void
    {
        SubscriptionPlan::where('price_annual', '>', 0)->each(function ($plan) {
            $monthlyCost = $plan->price * 12;
            $this->assertGreaterThan($plan->price_annual, $monthlyCost,
                "Annual plan '{$plan->name}' should be cheaper than 12 monthly payments"
            );
        });
    }

    public function test_plans_have_sort_order(): void
    {
        $plans = SubscriptionPlan::orderBy('sort_order')->get();
        $sortOrders = $plans->pluck('sort_order')->toArray();
        $this->assertEquals([0, 1, 2, 3], $sortOrders);
    }
}
