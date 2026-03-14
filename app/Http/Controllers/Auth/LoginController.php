<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\UserYms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = UserYms::where('username', $credentials['username'])
            ->where('system', 'MACROMIGRATION')
            ->first();

        if (!$user) {
            return redirect()->to('/login')->withErrors([
                'username' => 'Incorrect username or unauthorized system.',
            ])->withInput($request->only('username'));
        }

        // Check if password needs rehash (not properly bcrypt hashed)
        if (Hash::needsRehash($user->password)) {
            return redirect()->to('/login')->withErrors([
                'password' => 'Your password is not secure. Please contact support.',
            ])->withInput($request->only('username'));
        }

        // Validate password with bcrypt
        if (!Hash::check($credentials['password'], $user->password)) {
            return redirect()->to('/login')->withErrors([
                'password' => 'Incorrect password.',
            ])->withInput($request->only('username'));
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
