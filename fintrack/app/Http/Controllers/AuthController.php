<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectDashboard();
        }
        return view('auth.login');
    }

    // Tampilkan halaman register
    public function showRegisterForm()
    {
        if (Auth::check()) {
            return $this->redirectDashboard();
        }
        return view('auth.register');
    }

    // Proses registrasi user baru
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:100|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Proses login (dengan "ingat saya")
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember'); // cek apakah user centang "ingat saya"

        if (Auth::attempt($credentials, $remember)) {
            // regenerasi session untuk keamanan
            $request->session()->regenerate();
            return $this->redirectDashboard();
        }

        return back()->withErrors(['loginError' => 'Email atau password salah.']);
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout(); // hapus session & cookie remember
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }

    // Redirect berdasarkan role
    private function redirectDashboard()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dash');
        }

        return redirect()->route('dashboard');
    }

    // Halaman admin
    public function adminPage()
    {
        $user = Auth::user();

        if (!$user || !$user->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        return view('admin.dash', compact('user'));
    }
}
