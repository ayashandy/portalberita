<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Pengguna;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('pages.auth.login');
    }

    public function showRegister()
    {
        return view('pages.auth.register');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // Mencari user berdasarkan email_pengguna
        $user = Pengguna::where('email_pengguna', $credentials['email'])->first();

        if ($user && Hash::check($credentials['password'], $user->password_pengguna)) {
            Auth::login($user);
            return redirect('/')->with('success', 'Berhasil login');
        }

        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:pengguna,email_pengguna',
            'password' => [
                'required',
                'min:6',
                'regex:/^(?=.*[a-zA-Z])(?=.*[0-9]).{6,}$/'
            ],
            'role_pengguna' => 'required|in:user,admin'
        ]);

        $user = Pengguna::create([
            'nama_pengguna' => $request->name,
            'email_pengguna' => $request->email,
            'password_pengguna' => Hash::make($request->password),
            'role_pengguna' => $request ->role_pengguna,
        ]);

        Auth::login($user);
        return redirect()->route('showLogin')->with('success', 'Registrasi berhasil');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route(route: 'home')->with('success', 'Berhasil logout');
    }
}
