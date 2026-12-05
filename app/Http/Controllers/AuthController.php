<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    
    public function register(Request $request)
    {
        // 1. Validate user input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Create user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // 3. Automatically log in the new user
        Auth::login($user);

        // 4. Regenerate session
        $request->session()->regenerate();

        // 5. Redirect to projects
        return redirect()->route('projects.index');
    }

    public function showLogin(){
        return view('auth.login');
    }


    public function login(Request $request)
{
        // 1. Validate input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // 2. Generate unique throttle key
        $throttleKey = strtolower($request->input('email')) . '|' . $request->ip();

        // 3. Check login attempts
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors([
                    'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
                ])
                ->onlyInput('email');
        }

        // 4. Attempt login
        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            // 5. Clear failed attempts
            RateLimiter::clear($throttleKey);

            // 6. Regenerate session
            $request->session()->regenerate();

            return redirect()->intended(route('projects.index'));
        }

        // 7. Record failed attempt (60 seconds)
        RateLimiter::hit($throttleKey, 60);

        // 8. Login failed
        return back()
            ->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

}
