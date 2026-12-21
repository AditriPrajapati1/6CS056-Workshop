<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        if (Auth::attempt($credentials)) {
            $this->ensureUserHasStudentRecord(Auth::user());

            // Regenerate session after successful login
            $request->session()->regenerate();

            return redirect()
                ->intended(route('students.index'))
                ->with('success', 'You have logged in successfully!');
        }

        // Use one generic message for failed logins.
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
            'phone' => ['required', 'string', 'regex:/\A(?=.{7,20}\z)[0-9 +-]+\z/'],
            'address' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($validated) {
            // Create the user.
            // The database default assigns the role "user".
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);
            $user->forceFill(['role' => 'user'])->save();

            // A registered account should also appear in the student table.
            $student = Student::firstOrNew(['email' => $validated['email']]);
            $student->forceFill([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
            ]);
            $student->save();

            return $user;
        });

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

    private function ensureUserHasStudentRecord(User $user): void
    {
        $student = Student::firstOrNew(['email' => $user->email]);

        if (! $student->exists) {
            $student->forceFill([
                'user_id' => $user->id,
                'name' => $user->name,
                'phone' => '',
            ]);
            $student->save();
        } elseif ((int) $student->user_id !== (int) $user->id) {
            $student->forceFill([
                'user_id' => $user->id,
                'name' => $user->name,
            ]);
            $student->save();
        }
    }
}
