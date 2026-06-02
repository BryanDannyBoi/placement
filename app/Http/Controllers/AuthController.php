<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // -------------------------
    // REGISTER
    // -------------------------
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student',
        ]);

        Auth::login($user);

        $user->studentProfile()->create([
            'register_no' => 'TEMP-' . $user->id,
            'department' => 'Not Set',
            'cgpa' => 0.00,
            'skills' => 'Not added yet',
            'phone' => 'Not added',
        ]);

        return redirect()->route('student-profile.index')
            ->with('success', 'Account created successfully.');
    }

    // -------------------------
    // LOGIN
    // -------------------------
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('student.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials'
        ]);
    }

    // -------------------------
    // LOGOUT
    // -------------------------
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // ==========================================================
    // 🔐 SIMPLE FORGOT PASSWORD (SESSION BASED - FIXED)
    // ==========================================================

    // Step 1: Show email form
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // Step 2: Verify email and store in session
    public function checkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $user = User::where('email', $request->email)->first();

        // ✅ ONE CONSISTENT SESSION KEY (IMPORTANT FIX)
        session([
            'reset_user_id' => $user->id,
            'reset_user_email' => $user->email
        ]);

        return redirect()->route('password.reset.form')
            ->with('success', 'Email verified. Set your new password.');
    }

    // Step 3: Show reset form
    public function showResetForm()
    {
        if (!session()->has('reset_user_id')) {
            return redirect()->route('password.request')
                ->with('error', 'Please enter your email first.');
        }

        return view('auth.reset-password');
    }

    // Step 4: Update password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $userId = session('reset_user_id');

        if (!$userId) {
            return redirect()->route('password.request')
                ->with('error', 'Session expired. Try again.');
        }

        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('password.request')
                ->with('error', 'User not found.');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // ✅ CLEAR SESSION AFTER SUCCESS
        session()->forget(['reset_user_id', 'reset_user_email']);

        return redirect()->route('login')
            ->with('success', 'Password updated successfully!');
    }

    // -------------------------
    // ADMIN LOGIN
    // -------------------------
    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials) && Auth::user()->role === 'admin') {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid admin credentials'
        ]);
    }

    // -------------------------
    // ADMIN REGISTER
    // -------------------------
    public function showAdminRegister()
    {
        return view('auth.admin-register');
    }

    public function adminRegister(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $admin = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        Auth::login($admin);

        return redirect()->route('admin.dashboard');
    }
}