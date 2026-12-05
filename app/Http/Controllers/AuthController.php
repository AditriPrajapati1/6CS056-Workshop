<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Display the login page
    public function showLogin()
    {
        return view('auth.login');
    }

    // Process login form
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {

            // Regenerate session after successful login
            $request->session()->regenerate();

            return redirect()
                ->intended(route('students.index'))
                ->with('success', 'You have logged in successfully!');
        }

        // Do not reveal whether the email exists
        return back()
            ->withErrors([
                'email' => 'The provided credentials are incorrect.',
            ])
            ->onlyInput('email');
    }

    // Display registration page
    public function showRegister()
    {
        return view('auth.register');
    }

    // Process registration form
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', "regex:/^[\p{L}\p{M}]+(?:[ '-][\p{L}\p{M}]+)*$/u"],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Create the user.
        // The database default assigns the role "user".
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        // Automatically log in the new user
        Auth::login($user);

        // Regenerate session
        $request->session()->regenerate();

        return redirect()
            ->route('students.index')
            ->with('success', 'Your account has been registered successfully!');
    }

    // Log out the authenticated user
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidate the current session
        $request->session()->invalidate();

        // Generate a new CSRF token
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have logged out successfully!');
    }
}
