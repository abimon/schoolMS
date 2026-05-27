<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    protected $user;

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            /** @var \App\Models\User|null $user */
            $schoolId = $user?->currentSchool()?->id ?? null;
            Activity::record($user->id, 'user.login', 'User', $user->id, ['ip' => $request->ip()]);

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['email' => 'The provided credentials do not match our records.']);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($user) {
            /** @var \App\Models\User $user */
            $schoolId = $user->currentSchool()?->id ?? null;
            Activity::record($user->id, 'user.logout', 'User', $user->id);
        }

        return redirect('/');
    }
}
