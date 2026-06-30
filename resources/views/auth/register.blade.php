@extends('layouts.app')

@section('title', 'Daftar — MBG Kost')
@section('navbar-class', 'scrolled')

@section('nav-links')
    <li><a href="{{ route('home') }}">Home</a></li>
    <li><a href="{{ route('login') }}">Login</a></li>
    <li><a href="{{ route('register') }}" style="color:rgb(255,0,21)">Daftar</a></li>
@endsection

@section('content')

<div class="register-section" id="register">
    <div class="register-container">
        <div class="register-box">
            <h2 class="register-title">DAFTAR AKUN</h2>
            <div class="register-line"></div>

            @if ($errors->any())
                <div class="alert alert-error">⚠ {{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf

                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="nama" placeholder="Nama Lengkap"
                           value="{{ old('nama') }}" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-at"></i>
                    <input type="text" name="username" placeholder="Username"
                           value="{{ old('username') }}" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email"
                           value="{{ old('email') }}" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-phone"></i>
                    <input type="text" name="telepon" placeholder="No. Telepon"
                           value="{{ old('telepon') }}" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-venus-mars"></i>
                    <select name="gender" required>
                        <option value="" disabled {{ old('gender') ? '' : 'selected' }}>Jenis Kelamin</option>
                        <option value="Laki-laki"  {{ old('gender') === 'Laki-laki'  ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan"  {{ old('gender') === 'Perempuan'  ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                {{-- Pilih Tipe Akun --}}
                <div class="input-group">
                    <i class="fas fa-id-badge"></i>
                    <select name="role" required>
                        <option value="" disabled {{ old('role') ? '' : 'selected' }}>Daftar sebagai...</option>
                        <option value="pengguna" {{ old('role') === 'pengguna' ? 'selected' : '' }}>👤 Pencari Kost</option>
                        <option value="pemilik"  {{ old('role') === 'pemilik'  ? 'selected' : '' }}>🏠 Pemilik Kost</option>
                    </select>
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password (min. 6 karakter)" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
                </div>

                <button type="submit" class="login-btn register-btn">DAFTAR SEKARANG</button>
            </form>

            <p class="login-switch">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
        </div>
    </div>
</div>

@endsection
