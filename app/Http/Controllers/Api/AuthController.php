<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where(
            'email',
            $validated['email']
        )->first();

        // Check email and password
        if (
            !$user ||
            !Hash::check(
                $validated['password'],
                $user->password
            )
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password.',
            ], 401);
        }

        // Mobile app is only for Administrator
        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'This mobile application is for administrators only.',
            ], 403);
        }

        // Administrator account must be approved
        if ($user->status !== 'Approved') {
            return response()->json([
                'success' => false,
                'message' => 'Your administrator account is not approved.',
            ], 403);
        }

        /*
        |--------------------------------------------------------------------------
        | Create encrypted API token
        |--------------------------------------------------------------------------
        |
        | The API token does not have a time-based expiry.
        |
        | The token is still protected by:
        | - User ID
        | - Password fingerprint
        | - Random nonce
        |
        | If the administrator changes their password, the old token
        | becomes invalid automatically.
        |
        */

        $payload = [
            'sub' => $user->id,

            // Password fingerprint allows the token to become invalid
            // if the user's password is changed.
            'fp' => hash(
                'sha256',
                $user->password
            ),

            // Makes every issued token unique.
            'nonce' => Str::random(16),
        ];

        $token = Crypt::encryptString(
            json_encode($payload)
        );

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ]);
    }
}