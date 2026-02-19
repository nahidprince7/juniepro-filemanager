<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\Otp;
use App\Models\User;
use App\Notifications\OtpNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request to the application.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt to authenticate the user
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            Auth::logout(); // Logout the user as we'll authenticate after OTP verification

//            // Check if user is an admin
//            if (!$user->isAdmin()) {
//                throw ValidationException::withMessages([
//                    'email' => ['Only administrators can log in at this time.'],
//                ]);
//            }

            // Check if user is active
            if ($user->status !== UserStatus::ACTIVE) {
                throw ValidationException::withMessages([
                    'email' => ['Your account is not active. Please contact an administrator.'],
                ]);
            }

            // Generate OTP
            $otpModel = Otp::generateFor($user);

            // Send OTP notification
            $user->notify(new OtpNotification($otpModel->otp));

            // Store user ID in session for OTP verification
            $request->session()->put('auth_user_id', $user->id);

            return redirect()->route('otp.form');
        }

        throw ValidationException::withMessages([
            'email' => ['The provided credentials do not match our records.'],
        ]);
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
