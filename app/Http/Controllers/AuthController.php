<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }

    //Registration
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),  
        ]);

        return redirect()->route('login')->with('success', 'Registration successful');
    }

    //Login (including Session and Cookie)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Check if the front-end has selected "Remember me"
        $remember = $request->has('remember'); 

        // Try logging in. If $remember is true, Laravel will generate a long-term cookie using the remember_token from the users table.
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $request->session()->put('last_login_time', now()->toDateTimeString());

            return redirect()->intended('/');
        }

        return back()->withErrors(['email' => 'Incorrect username or password']);
    }

    //Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
