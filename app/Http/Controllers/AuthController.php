<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * ======================
     * HALAMAN LOGIN
     * ======================
     */
    public function showLogin()
    {
        return view('pages.login');
    }

    /**
     * ======================
     * PROSES LOGIN
     * ======================
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password salah',
                ])
                ->withInput();
        }

        // Login berhasil
        $request->session()->regenerate();

        $user = Auth::user();

        // Redirect berdasarkan role
        if ($user->role === 'admin') {
            return redirect('/admin/dashboard')
                ->with('success', 'Login admin berhasil');
        }

        return redirect('/')
            ->with('success', 'Login berhasil');
    }

    /**
     * ======================
     * HALAMAN REGISTER
     * ======================
     */
    public function showRegister()
    {
        return view('pages.register');
    }

    /**
     * ======================
     * PROSES REGISTER
     * ======================
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name'     => $validated['fullname'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'user', // default
        ]);

        // Auto login setelah register
        Auth::login($user);

        return redirect('/')
            ->with('success', 'Registrasi berhasil, Anda sudah login');
    }

    /**
     * ======================
     * LOGOUT
     * ======================
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Berhasil logout');
    }
}
