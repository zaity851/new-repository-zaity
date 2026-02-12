<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class logincontroller extends Controller
{
    public function index()
    {
        return view('login.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with([
                'error_type' => 'wrong_email',
                'error_message' => 'Wrong email address.',
            ])->withInput($request->only('email'));
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with([
                'error_type' => 'wrong_password',
                'error_message' => 'The password is incorrect, please try again.',
            ])->withInput($request->only('email'));
        }

        $remember = $request->has('remember');

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $remember)) {
            $request->session()->regenerate();

            // Generate JWT Token
            $token = auth('api')->login($user);
            $request->session()->put('jwt_token', $token);

            if ($user->user_type == 1) {
                return redirect()->intended('admin-dashboard');
            }
            elseif ($user->user_type == 2) {
                return redirect()->intended('hr-dashboard');
            }
            elseif ($user->user_type == 3) {
                return redirect()->intended('employees-dashboard');
            }

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
