<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ApiAuthenticate
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication token is required.',
            ], 401);
        }

        try {
            $decrypted = Crypt::decryptString($token);

            $payload = json_decode(
                $decrypted,
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid authentication token.',
            ], 401);
        }

        // Get token information.
        // There is intentionally NO time-based expiry.
        $userId = $payload['sub'] ?? null;
        $fingerprint = $payload['fp'] ?? null;

        if (!$userId || !$fingerprint) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid authentication token.',
            ], 401);
        }

        // Find the administrator account.
        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User account not found.',
            ], 401);
        }

        // Check password fingerprint.
        // Changing the password invalidates existing API tokens.
        $currentFingerprint = hash(
            'sha256',
            $user->password
        );

        if (
            !hash_equals(
                $fingerprint,
                $currentFingerprint
            )
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication token is no longer valid.',
            ], 401);
        }

        // Only administrators can use the Flutter application.
        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Administrator access required.',
            ], 403);
        }

        // Administrator must still be approved.
        if ($user->status !== 'Approved') {
            return response()->json([
                'success' => false,
                'message' => 'Administrator account is not approved.',
            ], 403);
        }

        // Set the authenticated user for the request.
        $request->setUserResolver(
            function () use ($user) {
                return $user;
            }
        );

        return $next($request);
    }
}