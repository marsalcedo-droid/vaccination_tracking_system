<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserLog; // ✅ Import the UserLog model

class LoginController extends Controller {
    public function showForm() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // ✅ Log the login action
            UserLog::create([
                'UserID' => Auth::id(),
                'Action' => 'Login',
                'IP' => $request->ip(),
                'Details' => 'User logged in successfully',
            ]);

            return redirect()->intended('/dashboard')->with('success','Welcome back!');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }

    public function logout(Request $request) {
        // ✅ Log the logout action BEFORE destroying session
        UserLog::create([
            'UserID' => Auth::id(),
            'Action' => 'Logout',
            'IP' => $request->ip(),
            'Details' => 'User logged out successfully',
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success','Logged out successfully.');
    }
}
