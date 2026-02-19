<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\UserProfileActivated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordSetupController extends Controller
{
    /**
     * Show the password setup form.
     */
    public function showSetupForm(string $token)
    {
        $user = User::where('remember_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')
                ->withErrors(['token' => 'Invalid or expired activation token.']);
        }

        return view('auth.passwords.setup', ['token' => $token]);
    }

    /**
     * Set up the user's password.
     */
    public function setup(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::where('remember_token', $request->token)->first();

        if (!$user) {
            return redirect()->route('login')
                ->withErrors(['token' => 'Invalid or expired activation token.']);
        }

        // Update the user's password and clear the token
        $user->password = Hash::make($request->password);
        $user->status = UserStatus::ACTIVE;
        $user->remember_token = null;
        $user->save();

        // Send notification to all admins that the user has activated their profile
        foreach (User::admins() as $admin) {
            $admin->notify(new UserProfileActivated($user));
        }

        return redirect()->route('login')
            ->with('success', 'Your password has been set successfully. You can now log in with your email and password.');
    }
}
