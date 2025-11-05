<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Show registration form
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Handle registration
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Create token for the user
        $token = $user->createToken('auth_token')->plainTextToken;

        // Store token in session
        session(['auth_token' => $token]);
        session(['user' => $user]);

        return redirect()->route('dashboard')->with('success', 'Registration successful!');
    }

    // Show login form
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'The provided credentials are incorrect.',
            ])->withInput();
        }

        // Create token for the user
        $token = $user->createToken('auth_token')->plainTextToken;

        // Store token in session
        session(['auth_token' => $token]);
        session(['user' => $user]);

        return redirect()->route('dashboard')->with('success', 'Login successful!');
    }

    // Handle logout
    public function logout(Request $request)
    {
        // Get user from session
        $user = session('user');

        if ($user) {
            // Delete all tokens for the user
            User::find($user['id'])->tokens()->delete();
        }

        // Clear session
        session()->forget(['auth_token', 'user']);

        return redirect()->route('login')->with('success', 'Logged out successfully!');
    }

    // Show dashboard
    public function dashboard()
    {
        if (!session('auth_token')) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        $user = session('user');
        return view('dashboard', compact('user'));
    }
}
