<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OtpVerificationController extends Controller
{
    /**
     * Show the OTP verification form.
     */
    public function showVerificationForm(Request $request)
    {
        if (!$request->session()->has('auth_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.verify-otp');
    }

    /**
     * Verify the OTP.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $userId = $request->session()->get('auth_user_id');

        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);

        if (!$user) {
            $request->session()->forget('auth_user_id');
            return redirect()->route('login')->withErrors(['email' => 'User not found.']);
        }

        // Find the latest unused OTP for this user
        $otp = Otp::where('user_id', $user->id)
            ->where('otp', $request->otp)
            ->where('used', false)
            ->latest()
            ->first();

        if (!$otp || !$otp->isValid()) {
            return back()->withErrors(['otp' => 'The OTP is invalid or has expired.']);
        }

        // Mark the OTP as used
        $otp->markAsUsed();

        // Log the user in
        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('auth_user_id');

        return redirect()->intended('/admin/dashboard');
    }
}
