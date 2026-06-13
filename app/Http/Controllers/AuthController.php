<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'))->with('success', 'Logged in successfully.');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Define common weak passwords list to prevent weak password vulnerability
        $weakPasswords = [
            '12345678', 'password', 'password123', 'admin123', 'qwertyui', 
            'qwerty123', 'welcome123', 'secure123', 'studylms123', 'exam2026'
        ];

        // 16. Implement a check for common web security vulnerabilities: Weak Passwords
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => [
                'required',
                'string',
                'min:8', // At least 8 characters
                'regex:/[a-z]/', // Must contain lowercase
                'regex:/[A-Z]/', // Must contain uppercase
                'regex:/[0-9]/', // Must contain digit
                'regex:/[@$!%*#?&]/' // Must contain special character
            ],
            'password_confirmation' => 'required|same:password'
        ], [
            'password.regex' => 'The password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
            'password.min' => 'The password must be at least 8 characters long.'
        ]);

        // Custom validation check for dictionary-based weak passwords
        $validator->after(function ($validator) use ($request, $weakPasswords) {
            $password = $request->input('password');
            if ($password && in_array(strtolower($password), $weakPasswords)) {
                $validator->errors()->add('password', 'This password is too common and easily guessable. Please choose a more secure password.');
            }
        });

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Create User
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 5. Any newly registered users should take the student role by default.
        $user->assignRole('student');

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Registration successful. Welcome to Secure Study LMS!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}
