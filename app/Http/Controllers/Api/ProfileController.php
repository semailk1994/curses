<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function update(Request $request): JsonResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20',
            'bio' => 'sometimes|nullable|string|max:5000',
            'avatar' => 'sometimes|nullable|string|max:255',
            'telegram_id' => 'sometimes|nullable|string|max:255',
            'country' => 'sometimes|nullable|string|max:100',
            'city' => 'sometimes|nullable|string|max:100',
            'occupation' => 'sometimes|nullable|string|max:255',
            'education' => 'sometimes|nullable|string|max:255',
            'programming_experience' => 'sometimes|nullable|string|in:beginner,intermediate,advanced,expert',
            'interests' => 'sometimes|nullable|array',
            'notification_settings' => 'sometimes|nullable|array',
            'preferences' => 'sometimes|nullable|array',
        ]);

        $userFields = ['name', 'phone', 'bio', 'avatar', 'telegram_id', 'preferences'];
        $profileFields = ['country', 'city', 'occupation', 'education', 'programming_experience', 'interests', 'notification_settings'];

        $userData = array_intersect_key($validated, array_flip($userFields));
        if (!empty($userData)) {
            $user->update($userData);
        }

        $profileData = array_intersect_key($validated, array_flip($profileFields));
        if (!empty($profileData)) {
            $user->profile()->updateOrCreate(['user_id' => $user->id], $profileData);
        }

        return response()->json($user->fresh()->load('profile'));
    }

    public function changePassword(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Current password is incorrect.'], 422);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return response()->json(['message' => 'Password changed successfully.']);
    }

    public function achievements(): JsonResponse
    {
        $achievements = Auth::user()->achievements()->orderBy('earned_at', 'desc')->get();
        return response()->json($achievements);
    }

    public function certificates(): JsonResponse
    {
        $certificates = Auth::user()->certificates()->with('course')->orderBy('issued_at', 'desc')->get();
        return response()->json($certificates);
    }
}
