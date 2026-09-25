<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeviceToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeviceTokenController extends Controller
{
    /**
     * Register or refresh the current admin's FCM device token.
     */
    public function store(Request $request): JsonResponse
    {
        $admin = $request->user();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $validated = $request->validate([
            'token' => [
                'required',
                'string',
            ],

            'platform' => [
                'nullable',
                'string',
                'max:50',
            ],
        ]);

        $token = trim($validated['token']);

        if ($token === '') {
            return response()->json([
                'success' => false,
                'message' => 'Device token is required.',
            ], 422);
        }

        $platform = $validated['platform'] ?? 'android';

        $deviceToken = DeviceToken::where('token', $token)->first();

        if ($deviceToken) {
            $deviceToken->user_id = $admin->id;
            $deviceToken->platform = $platform;
            $deviceToken->last_seen_at = now();
            $deviceToken->save();
        } else {
            $deviceToken = DeviceToken::create([
                'user_id' => $admin->id,
                'token' => $token,
                'platform' => $platform,
                'last_seen_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Device token registered successfully.',
            'device_token' => [
                'id' => $deviceToken->id,
                'platform' => $deviceToken->platform,
                'last_seen_at' => optional(
                    $deviceToken->last_seen_at
                )->toISOString(),
            ],
        ]);
    }
}