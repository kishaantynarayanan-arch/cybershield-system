<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\QrLoginChallenge;
use App\Mail\SendOtpMail;

class QrLoginController extends Controller
{
    public function show(Request $request)
    {
        $userId = session('qr_login_user_id');

        if (!$userId) {
            return redirect()->route('login')->withErrors([
                'email' => 'QR verification session has expired. Please login again.'
            ]);
        }

        $user = User::find($userId);

        if (!$user || !in_array($user->role, ['employee', 'admin'], true)) {
            session()->forget('qr_login_user_id');

            return redirect()->route('login')->withErrors([
                'email' => 'Invalid QR verification request.'
            ]);
        }

        if ($user->status !== 'Approved' || !$user->requires_qr || $user->otp_verified) {
            session()->forget('qr_login_user_id');
            return redirect()->route('login');
        }

        // Expire any previous pending QR challenges for this user.
        QrLoginChallenge::where('user_id', $user->id)
            ->where('status', 'pending')
            ->update(['status' => 'expired']);

        // Generate a new secure QR challenge token.
        $token = bin2hex(random_bytes(32));

        $challenge = QrLoginChallenge::create([
            'user_id' => $user->id,
            'token' => $token,
            'status' => 'pending',
            'expires_at' => now()->addMinutes(5),
            'approved_at' => null,
        ]);

        session([
            'qr_login_challenge_id' => $challenge->id,
            'qr_login_token' => $token,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Phone-accessible QR verification URL
        |--------------------------------------------------------------------------
        |
        | APP_URL remains:
        | http://127.0.0.1:8000
        |
        | This allows the CyberShield website to continue operating normally
        | on the laptop.
        |
        | QR_BASE_URL is used only for the URL encoded inside the QR code so
        | that a phone on the same network can contact the Laravel server.
        |
        */

        $qrBaseUrl = rtrim(
            env('QR_BASE_URL', config('app.url')),
            '/'
        );

        $qrUrl = $qrBaseUrl . '/qr-approve/' . $token;

        return view('auth.qr-verification', [
            'user' => $user,
            'challenge' => $challenge,
            'qrUrl' => $qrUrl,
        ]);
    }

    public function status(Request $request, $token)
    {
        $sessionToken = session('qr_login_token');

        if (!$sessionToken || !hash_equals($sessionToken, $token)) {
            return response()->json([
                'status' => 'invalid'
            ], 403);
        }

        $challenge = QrLoginChallenge::where('token', $token)->first();

        if (!$challenge) {
            return response()->json([
                'status' => 'invalid'
            ], 404);
        }

        // Automatically expire the challenge when its expiry time passes.
        if (
            $challenge->status === 'pending' &&
            $challenge->expires_at->isPast()
        ) {
            $challenge->status = 'expired';
            $challenge->save();
        }

        /*
        |--------------------------------------------------------------------------
        | QR approved from phone
        |--------------------------------------------------------------------------
        |
        | Once the phone approves the QR challenge, the computer detects the
        | approved status through polling. We then generate and email the OTP.
        |
        */

        if ($challenge->status === 'approved') {
            $userId = session('qr_login_user_id');

            if (
                !$userId ||
                (int) $userId !== (int) $challenge->user_id
            ) {
                return response()->json([
                    'status' => 'invalid'
                ], 403);
            }

            session([
                'qr_verified' => true
            ]);

            $user = User::find($challenge->user_id);

            if (!$user) {
                session()->forget([
                    'qr_login_user_id',
                    'qr_login_challenge_id',
                    'qr_login_token',
                    'qr_verified'
                ]);

                return response()->json([
                    'status' => 'invalid'
                ], 404);
            }

            // Generate OTP after successful QR verification.
            $otp = rand(100000, 999999);

            $user->otp = $otp;
            $user->otp_verified = false;
            $user->failed_login = 0;
            $user->save();

            // Send OTP to the registered email address.
            Mail::to($user->email)->send(
                new SendOtpMail($otp)
            );

            session([
                'otp_email' => $user->email
            ]);

            // User must complete OTP before being authenticated.
            Auth::logout();

            // QR challenge can only be used once.
            $challenge->status = 'used';
            $challenge->save();

            session()->forget([
                'qr_login_user_id',
                'qr_login_challenge_id',
                'qr_login_token',
                'qr_verified'
            ]);

            return response()->json([
                'status' => 'approved',
                'redirect' => route('otp.page'),
            ]);
        }

        if ($challenge->status === 'expired') {
            return response()->json([
                'status' => 'expired'
            ]);
        }

        if ($challenge->status === 'used') {
            return response()->json([
                'status' => 'used'
            ]);
        }

        return response()->json([
            'status' => 'pending',
            'expires_at' => $challenge->expires_at->toIso8601String(),
        ]);
    }

    public function approvePage($token)
    {
        $challenge = QrLoginChallenge::where('token', $token)->first();

        if (!$challenge) {
            return view('auth.qr-approve', [
                'error' => 'This QR verification request is invalid.'
            ]);
        }

        if (!$challenge->isValid()) {
            return view('auth.qr-approve', [
                'error' => 'This QR verification request has expired or has already been used.'
            ]);
        }

        $user = $challenge->user;

        if (!$user) {
            return view('auth.qr-approve', [
                'error' => 'CyberShield account could not be found.'
            ]);
        }

        if (!in_array($user->role, ['employee', 'admin'], true)) {
            return view('auth.qr-approve', [
                'error' => 'This account is not eligible for QR verification.'
            ]);
        }

        return view('auth.qr-approve', [
            'challenge' => $challenge,
            'user' => $user,
            'error' => null,
        ]);
    }

    public function approve(Request $request, $token)
    {
        $challenge = QrLoginChallenge::where('token', $token)->first();

        if (!$challenge) {
            return back()->withErrors([
                'qr' => 'This QR verification request is invalid.'
            ]);
        }

        if (!$challenge->isValid()) {
            return back()->withErrors([
                'qr' => 'This QR verification request has expired or has already been used.'
            ]);
        }

        $user = $challenge->user;

        if (!$user) {
            return back()->withErrors([
                'qr' => 'CyberShield account could not be found.'
            ]);
        }

        if (!in_array($user->role, ['employee', 'admin'], true)) {
            return back()->withErrors([
                'qr' => 'This account is not eligible for QR verification.'
            ]);
        }

        if (
            $user->status !== 'Approved' ||
            !$user->requires_qr ||
            $user->otp_verified
        ) {
            return back()->withErrors([
                'qr' => 'This account is not eligible for QR verification.'
            ]);
        }

        // Phone has verified the account.
        $challenge->status = 'approved';
        $challenge->approved_at = now();
        $challenge->save();

        return view('auth.qr-approve-success', [
            'user' => $user
        ]);
    }
}