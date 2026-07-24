<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    /**
     * Show the registration form
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:attendee,organiser',
        ]);

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_approved' => $request->role === 'organiser' ? false : true, // Organiser needs approval
        ]);

        event(new Registered($user));

        // Log the user in
        Auth::login($user);

        // Redirect based on role
        if ($user->role === 'organiser' && !$user->is_approved) {
            return redirect()->route('home')
                ->with('warning', 'Your organiser account is pending admin approval. You will be able to create events once approved.');
        }

        return redirect()->route('home')
            ->with('success', 'Registration successful! Welcome to EventHub.');
    }
}