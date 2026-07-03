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

        $price = $request->period === 'annual' ? ($plan->price_annual ?? $plan->price * 12) : $plan->price;

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'payment_method' => $request->payment_method,
            'subscription_id' => 'sub_' . Str::random(20),
            'started_at' => now(),
            'expires_at' => now()->addMonth(),
            'auto_renew' => true,
        ]);

        // Create payment record (mock)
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
