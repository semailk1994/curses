<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    public function plans(): JsonResponse
    {
        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return response()->json($plans);
    }

    public function subscribe(Request $request): JsonResponse
    {
        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
            'payment_method' => 'required|string|max:50',
            'period' => 'required|in:monthly,annual',
        ]);

        $plan = SubscriptionPlan::findOrFail($request->plan_id);
        $user = Auth::user();

        // Cancel existing active subscriptions
        Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->update(['status' => 'canceled', 'canceled_at' => now()]);

        $price = $request->period === 'annual'
            ? ($plan->price_annual ?? $plan->price * 12)
            : $plan->price;

        $expiresAt = $request->period === 'annual'
            ? now()->addYear()
            : now()->addMonth();

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'payment_method' => $request->payment_method,
            'subscription_id' => 'sub_' . Str::random(20),
            'started_at' => now(),
            'expires_at' => $expiresAt,
            'auto_renew' => true,
        ]);

        Payment::create([
            'user_id' => $user->id,
            'subscription_id' => $subscription->id,
            'amount' => $price,
            'currency' => $plan->currency,
            'payment_method' => $request->payment_method,
            'transaction_id' => 'txn_' . Str::random(20),
            'status' => 'completed',
            'description' => "Subscription: {$plan->name} ({$request->period})",
        ]);

        return response()->json($subscription->load('plan'), 201);
    }

    public function upgrade(Request $request): JsonResponse
    {
        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
            'period' => 'required|in:monthly,annual',
        ]);

        $plan = SubscriptionPlan::findOrFail($request->plan_id);
        $user = Auth::user();

        $active = Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if ($active && $active->plan_id === $plan->id) {
            return response()->json(['message' => 'You are already on this plan.'], 400);
        }

        if ($active) {
            $active->update(['status' => 'canceled', 'canceled_at' => now()]);
        }

        $price = $request->period === 'annual'
            ? ($plan->price_annual ?? $plan->price * 12)
            : $plan->price;

        $expiresAt = $request->period === 'annual'
            ? now()->addYear()
            : now()->addMonth();

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'payment_method' => 'card',
            'subscription_id' => 'sub_' . Str::random(20),
            'started_at' => now(),
            'expires_at' => $expiresAt,
            'auto_renew' => true,
        ]);

        Payment::create([
            'user_id' => $user->id,
            'subscription_id' => $subscription->id,
            'amount' => $price,
            'currency' => $plan->currency,
            'payment_method' => 'card',
            'transaction_id' => 'txn_' . Str::random(20),
            'status' => 'completed',
            'description' => "Upgrade: {$plan->name} ({$request->period})",
        ]);

        return response()->json($subscription->load('plan'), 201);
    }

    public function history(): JsonResponse
    {
        $subscriptions = Subscription::where('user_id', Auth::id())
            ->with('plan')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($subscriptions);
    }

    public function testOverride(Request $request): JsonResponse
    {
        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
            'days' => 'sometimes|integer|min:1|max:3650',
        ]);

        $user = Auth::user();
        $plan = SubscriptionPlan::findOrFail($request->plan_id);
        $days = $request->input('days', 30);

        Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->update(['status' => 'canceled', 'canceled_at' => now()]);

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'payment_method' => 'test',
            'subscription_id' => 'sub_test_' . Str::random(10),
            'started_at' => now(),
            'expires_at' => now()->addDays($days),
            'auto_renew' => false,
        ]);

        Payment::create([
            'user_id' => $user->id,
            'subscription_id' => $subscription->id,
            'amount' => 0,
            'currency' => $plan->currency,
            'payment_method' => 'test',
            'transaction_id' => 'txn_test_' . Str::random(10),
            'status' => 'completed',
            'description' => "Test override: {$plan->name} ({$days} days)",
        ]);

        return response()->json($subscription->load('plan'), 201);
    }

    public function cancel(Request $request): JsonResponse
    {
        $subscription = Subscription::where('user_id', Auth::id())
            ->where('status', 'active')
            ->firstOrFail();

        $subscription->update([
            'status' => 'canceled',
            'canceled_at' => now(),
            'auto_renew' => false,
        ]);

        return response()->json(['message' => 'Subscription canceled.']);
    }

    public function status(): JsonResponse
    {
        $subscription = Subscription::where('user_id', Auth::id())
            ->with('plan')
            ->latest()
            ->first();

        return response()->json([
            'has_subscription' => !is_null($subscription) && $subscription->isActive(),
            'subscription' => $subscription,
        ]);
    }

    public function webhook(Request $request): JsonResponse
    {
        // Mock webhook handler for subscription payment notifications
        $payload = $request->all();

        // Log the webhook event
        \Illuminate\Support\Facades\Log::info('Subscription webhook received', $payload);

        return response()->json(['message' => 'Webhook received.', 'status' => 'ok']);
    }
}
