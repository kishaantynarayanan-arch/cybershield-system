<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Services\UserBehaviorService;

class OTPController extends Controller
{
    public function show()
    {
        return view('auth.otp');
    }

    public function verify(Request $request)
    {
        $request->validate(['otp' => 'required']);

        $email = session('otp_email');

        if (!$email) {
            return redirect()->route('login')->withErrors([
                'email' => 'OTP verification session has expired. Please login again.'
            ]);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            session()->forget('otp_email');
            return redirect()->route('login');
        }

        if ((string) $request->otp === (string) $user->otp) {
            $user->otp_verified = true;
            $user->requires_qr = false;
            $user->otp = null;
            $user->failed_login = 0;
            $user->save();

            auth()->login($user);
            session()->forget('otp_email');

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Administrator verification completed successfully.');
            }

            if ($user->role === 'employee') {
                $user->increment('login_count');
                $user->failed_login = 0;
                $user->save();

                app(UserBehaviorService::class)
                    ->recordSuccessfulLogin($user, $request);

                return redirect()->route('employee.dashboard')
                    ->with('success', 'Account verification completed successfully.');
            }

            auth()->logout();
            return redirect()->route('login')->withErrors(['email' => 'Invalid account role.']);
        }

        return back()->withErrors(['otp' => 'Invalid OTP']);
    }
}
