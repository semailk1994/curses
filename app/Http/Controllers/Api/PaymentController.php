<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function create(Request $request): JsonResponse
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'payment_method' => 'required|string|max:50',
            'description' => 'nullable|string|max:255',
        ]);

        $payment = Payment::create([
            'user_id' => Auth::id(),
            'amount' => $request->amount,
            'currency' => $request->currency,
            'payment_method' => $request->payment_method,
            'transaction_id' => 'txn_' . Str::random(20),
            'status' => 'completed', // Mock: auto-complete
            'description' => $request->description,
            'payment_data' => [
                'method' => $request->payment_method,
                'timestamp' => now()->toIso8601String(),
            ],
        ]);

        return response()->json($payment, 201);
    }

    public function history(): JsonResponse
    {
        $payments = Payment::where('user_id', Auth::id())
            ->with('subscription.plan')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($payments);
    }

    public function callback(Request $request): JsonResponse
    {
        // Mock callback handler for payment gateway webhooks
        $request->validate([
            'transaction_id' => 'required|string',
            'status' => 'required|string|in:completed,failed,pending',
        ]);

        $payment = Payment::where('transaction_id', $request->transaction_id)->first();

        if (!$payment) {
            return response()->json(['message' => 'Transaction not found.'], 404);
        }

        $payment->update([
            'status' => $request->status,
            'payment_data' => array_merge($payment->payment_data ?? [], [
                'callback_received' => now()->toIso8601String(),
                'callback_status' => $request->status,
            ]),
        ]);

        return response()->json(['message' => 'Callback processed.', 'status' => $payment->status]);
    }
}
