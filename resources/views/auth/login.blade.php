@extends('layouts.app')

@section('title', 'Login — MBG Kost')
@section('navbar-class', 'scrolled')

@section('nav-links')
    <li><a href="{{ route('home') }}">Home</a></li>
    <li><a href="{{ route('login') }}" style="color:rgb(139,90,43)">Login</a></li>
    <li><a href="{{ route('register') }}">Daftar</a></li>
@endsection

@section('content')

<div class="login-section" id="login">
    <div class="login-container">
        <div class="login-box">
            <h2 class="login-title">LOGIN</h2>

            {{-- Info kalau diarahkan dari halaman pesan kamar --}}
            @if (session('info'))
                <div class="alert alert-error" style="background:rgba(139,90,43,0.15); border-color:rgba(139,90,43,0.4); color:rgb(200,160,120);">
                    ℹ {{ session('info') }}
                </div>
            @endif

            {{-- Flash success (dari register) --}}
            @if (session('success'))
                <div class="alert alert-success">✔ {{ session('success') }}</div>
            @endif

            {{-- Error --}}
            @if ($errors->any())
                <div class="alert alert-error">⚠ {{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf

                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Username"
                           value="{{ old('username') }}" required autofocus>
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <button type="submit" class="login-btn">MASUK</button>
            </form>

            <p class="login-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
        </div>
    </div>
</div>

@endsection
