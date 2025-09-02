<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login'); // You can change to match your Blade
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', // default role
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Registration successful. Please login.',
            'prefill' => ['email' => $user->email], // optional: use this to prefill login email
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return response()->json([
                'status' => 'success',
                'role'   => Auth::user()->role,
                'user'   => [
                    'name'  => Auth::user()->name,
                    'email' => Auth::user()->email,
                ],
            ]);
        }

        // If this was an AJAX/JSON request, return JSON error
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Invalid credentials. Please try again.',
            ], 422);
        }

        // Otherwise, fallback to flash+redirect (non-AJAX)
        return redirect()->back()
            ->with('login_error', 'Invalid credentials. Please try again.')
            ->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
