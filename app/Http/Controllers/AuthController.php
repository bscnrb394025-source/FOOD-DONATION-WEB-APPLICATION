<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

use App\Models\User;
use App\Models\Donor;
use App\Models\Recipient;

class AuthController extends Controller
{
    /**
     * Show registration page
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Register a new user
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20',
            'location' => 'required|string|max:255',
            'role' => 'required|in:donor,recipient',
            'password' => ['required', 'confirmed', Password::min(4)],
        ]);

        DB::transaction(function () use ($data) {

            // Create the main user account
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'location' => $data['location'],
                'role' => $data['role'],
                'password' => Hash::make($data['password']),
            ]);

            // Create donor profile
            if ($data['role'] === 'donor') {
                Donor::create([
                    'user_id' => $user->user_id,
                    'donor_type' => 'individual',
                ]);
            }

            // Create recipient profile
            if ($data['role'] === 'recipient') {
                Recipient::create([
                    'user_id' => $user->user_id,
                    'organisation_name' => $data['name'],
                    'need_category' => null,
                ]);
            }
        });

        return redirect('/login')
            ->with('success', 'Registration successful. Please log in.');
    }

    /**
     * Show login page
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect('/dashboard')
                ->with('success', 'Welcome to FoodShare!');
        }

        return back()
            ->withErrors([
                'email' => 'The email or password is incorrect.',
            ])
            ->onlyInput('email');
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'You have logged out successfully.');
    }
}
