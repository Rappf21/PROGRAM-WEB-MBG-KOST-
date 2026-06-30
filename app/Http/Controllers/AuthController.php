<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ─── Login ────────────────────────────────────────────
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi!',
            'password.required' => 'Password wajib diisi!',
        ]);

        $pengguna = Pengguna::where('username', $request->username)->first();

        if (!$pengguna) {
            return back()->withErrors(['username' => 'Username tidak ditemukan!'])->withInput();
        }

        if (!Hash::check($request->password, $pengguna->password)) {
            return back()->withErrors(['password' => 'Password salah!'])->withInput();
        }

        Auth::login($pengguna);
        $request->session()->regenerate();

        // Jika ada tujuan sebelumnya (misal mau pesan kamar), balik ke sana
        if ($request->session()->has('url.intended')) {
            $url = $request->session()->pull('url.intended');
            return redirect($url);
        }

        // Redirect default sesuai role
        return match($pengguna->role ?? 'pengguna') {
            'admin'   => redirect()->route('dashboard'),
            'pemilik' => redirect()->route('pemilik.dashboard'),
            default   => redirect()->route('home'),
        };
    }

    // ─── Register ─────────────────────────────────────────
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama'       => 'required|string|max:100',
            'username'   => 'required|string|max:50|unique:pengguna,username',
            'email'      => 'required|email|max:100|unique:pengguna,email',
            'telepon'    => 'required|string|max:20',
            'gender'     => 'required|in:Laki-laki,Perempuan',
            'role'       => 'required|in:pengguna,pemilik',
            'password'   => 'required|string|min:6|confirmed',
        ], [
            'nama.required'      => 'Nama wajib diisi!',
            'username.required'  => 'Username wajib diisi!',
            'username.unique'    => 'Username sudah digunakan!',
            'email.required'     => 'Email wajib diisi!',
            'email.email'        => 'Format email tidak valid!',
            'email.unique'       => 'Email sudah digunakan!',
            'telepon.required'   => 'No. telepon wajib diisi!',
            'gender.required'    => 'Jenis kelamin wajib dipilih!',
            'role.required'      => 'Pilih tipe akun!',
            'password.required'  => 'Password wajib diisi!',
            'password.min'       => 'Password minimal 6 karakter!',
            'password.confirmed' => 'Konfirmasi password tidak cocok!',
        ]);

        Pengguna::create([
            'nama'     => $request->nama,
            'username' => $request->username,
            'email'    => $request->email,
            'telepon'  => $request->telepon,
            'gender'   => $request->gender,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Silakan login.');
    }

    // ─── Logout ───────────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
