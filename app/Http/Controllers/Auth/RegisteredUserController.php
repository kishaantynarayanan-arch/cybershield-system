<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\AdminRegistrationCreated;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    /** @throws ValidationException */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'role' => ['required', 'string', Rule::in(['employee', 'admin'])],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'agree_terms' => ['accepted'],
        ]);

        $isAdminRegistration = $validated['role'] === 'admin';

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => $isAdminRegistration ? 'Approved' : 'Pending',
            'requires_qr' => true,
            'otp_verified' => false,
        ]);

        event(new Registered($user));

        if ($isAdminRegistration) {
            Mail::to($user->email)->send(new AdminRegistrationCreated($user));

            return redirect()
                ->route('login')
                ->with('success', 'Administrator registration successful. A confirmation email has been sent to your registered email address. Please sign in to complete QR verification.');
        }

        return redirect()
            ->route('waiting.approval')
            ->with('success', 'Employee registration successful. Waiting for administrator approval.');
    }
}
