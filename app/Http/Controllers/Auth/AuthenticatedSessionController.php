<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use App\Mail\SendOtpMail;
use App\Models\SecurityAlert;
use App\Services\UserBehaviorService;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();
        $user = auth()->user();

        if ($user->role === 'admin') {
            if ($user->status === 'Pending') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your administrator account is not approved.']);
            }

            if ($user->status === 'Rejected') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your administrator account has been rejected.']);
            }

            if ($user->status === 'Blocked' || $user->status === 'Permanently Blocked') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your administrator account has been blocked.']);
            }

            if (!$user->otp_verified) {
                if ($user->requires_qr) {
                    session(['qr_login_user_id' => $user->id]);
                    Auth::logout();
                    return redirect()->route('qr.login');
                }

                $otp = rand(100000, 999999);
                $user->otp = $otp;
                $user->otp_verified = false;
                $user->failed_login = 0;
                $user->save();

                Mail::to($user->email)->send(new SendOtpMail($otp));
                session(['otp_email' => $user->email]);
                Auth::logout();

                return redirect()
                    ->route('otp.page')
                    ->with('success', 'Your account requires one-time verification. An OTP has been sent to your registered email address.');
            }

            $user->increment('login_count');
            $user->failed_login = 0;
            $user->save();

            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'employee') {
            if ($user->status === 'Pending') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account is waiting for admin approval.']);
            }

            if ($user->status === 'Rejected') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account has been rejected by the administrator.']);
            }

            if ($user->status === 'Blocked' || $user->status === 'Permanently Blocked') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account has been permanently blocked by the administrator.']);
            }

            if (!$user->otp_verified) {
                if ($user->requires_qr) {
                    session(['qr_login_user_id' => $user->id]);
                    Auth::logout();
                    return redirect()->route('qr.login');
                }

                $otp = rand(100000, 999999);
                $user->otp = $otp;
                $user->otp_verified = false;
                $user->failed_login = 0;
                $user->save();

                Mail::to($user->email)->send(new SendOtpMail($otp));
                session(['otp_email' => $user->email]);
                Auth::logout();

                return redirect()
                    ->route('otp.page')
                    ->with('success', 'Your account requires one-time verification. An OTP has been sent to your registered email address.');
            }

            $user->increment('login_count');
            $user->failed_login = 0;
            $user->save();

            // Record the real successful login. The service detects new IP/device
            // and lets Isolation Forest decide the overall behaviour risk.
            app(UserBehaviorService::class)
                ->recordSuccessfulLogin($user, $request);
            return redirect()->route('employee.dashboard');
        }

        return redirect('/');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
