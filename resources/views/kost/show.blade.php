@extends('layouts.app')

@section('title', $kost->nama . ' — MBG')
@section('navbar-class', 'scrolled')

@section('nav-links')
    <li><a href="{{ route('home') }}">Home</a></li>
    <li><a href="{{ route('kost.index') }}" style="color:rgb(139,90,43)">Cari Kost</a></li>
    @auth
        @if (Auth::user()->role === 'admin')
            <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
        @elseif (Auth::user()->role === 'pemilik')
            <li><a href="{{ route('pemilik.dashboard') }}">Dashboard</a></li>
        @else
            <li><a href="{{ route('pemesanan.riwayat') }}">Pesanan Saya</a></li>
        @endif
        <li>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" style="background:none;border:none;color:white;cursor:pointer;font:inherit;font-size:20px;">Logout</button>
            </form>
        </li>
    @else
        <li><a href="{{ route('login') }}">Login</a></li>
        <li><a href="{{ route('register') }}">Daftar</a></li>
    @endauth
@endsection

@section('content')
<div style="padding-top:100px; min-height:100vh; padding-bottom:60px;">
    <div style="max-width:900px; margin:0 auto; padding:40px 20px;">

        <p style="color:rgba(255,255,255,0.4); font-size:13px; margin-bottom:24px;">
            <a href="{{ route('kost.index') }}" style="color:rgba(255,255,255,0.4); text-decoration:none;">← Kembali ke daftar kost</a>
        </p>

        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom:20px;">⚠ {{ $errors->first() }}</div>
        @endif

        <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:20px; overflow:hidden;">

            <div style="height:220px; background:linear-gradient(135deg, rgba(139,90,43,0.4), rgba(74,51,34,0.6)); display:flex; align-items:center; justify-content:center; position:relative;">
                <span style="font-size:72px;"></span>
                <span style="position:absolute; top:16px; right:16px; padding:6px 16px; border-radius:20px; font-size:13px; font-weight:bold;
                    background: {{ $kost->status === 'tersedia' ? 'rgba(0,200,100,0.85)' : 'rgba(255,50,50,0.85)' }}; color:white;">
                    {{ $kost->status === 'tersedia' ? '✓ Tersedia' : '✗ Penuh' }}
                </span>
                <span style="position:absolute; top:16px; left:16px; padding:6px 16px; border-radius:20px; font-size:13px; background:rgba(0,0,0,0.5); color:white; border:1px solid rgba(255,255,255,0.2);">
                    Kost {{ $kost->tipe }}
                </span>
            </div>

            <div style="padding:30px;">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
                    <div>
                        <h1 style="color:white; font-size:26px; margin-bottom:6px;">{{ $kost->nama }}</h1>
                        <p style="color:rgba(255,255,255,0.5); font-size:14px;">📍 {{ $kost->alamat }}, {{ $kost->kota }}</p>
                    </div>
                    <div style="text-align:right;">
                        <p style="color:white; font-size:28px; font-weight:bold;">{{ $kost->harga_format }}</p>
                        <p style="color:white; font-size:12px;">per bulan</p>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(140px,1fr)); gap:12px; margin-bottom:24px;">
                    <div style="background:rgba(255,255,255,0.06); border-radius:10px; padding:14px; text-align:center;">
                        <p style="font-size:22px; margin-bottom:4px;"></p>
                        <p style="color:white; font-size:15px; font-weight:bold;">{{ $kost->luas_kamar }} m²</p>
                        <p style="color:rgba(255,255,255,0.4); font-size:11px;">Luas Kamar</p>
                    </div>
                    <div style="background:rgba(255,255,255,0.06); border-radius:10px; padding:14px; text-align:center;">
                        <p style="font-size:22px; margin-bottom:4px;"></p>
                        <p style="color:white; font-size:15px; font-weight:bold;">{{ $kost->stok_kamar }}</p>
                        <p style="color:rgba(255,255,255,0.4); font-size:11px;">Kamar Tersisa</p>
                    </div>
                    <div style="background:rgba(255,255,255,0.06); border-radius:10px; padding:14px; text-align:center;">
                        <p style="font-size:22px; margin-bottom:4px;"></p>
                        <p style="color:white; font-size:15px; font-weight:bold;">{{ $kost->tipe }}</p>
                        <p style="color:rgba(255,255,255,0.4); font-size:11px;">Tipe Kost</p>
                    </div>
                </div>

                <div style="margin-bottom:28px;">
                    <h3 style="color:white; font-size:15px; margin-bottom:12px;">Fasilitas</h3>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        @foreach ($kost->fasilitas_array as $fas)
                            <span style="padding:6px 14px; background:rgba(139,90,43,0.15); border:1px solid rgba(139,90,43,0.3); border-radius:20px; font-size:13px; color:rgba(220,190,160,0.9);">
                                ✓ {{ trim($fas) }}
                            </span>
                        @endforeach
                    </div>
                </div>

                @if ($kost->status === 'tersedia')
                    <a href="{{ route('pemesanan.create', $kost->id) }}"
                       style="display:block; text-align:center; padding:14px; background:rgb(139,90,43); color:white; border-radius:12px; text-decoration:none; font-size:16px; font-weight:bold; letter-spacing:1px;">
                        PESAN KAMAR INI
                    </a>
                    <p style="text-align:center; color:rgba(255,255,255,0.35); font-size:12px; margin-top:10px;">
                        @guest
                            Kamu akan diminta login sebelum lanjut memesan
                        @endguest
                    </p>
                @else
                    <div style="text-align:center; padding:14px; background:rgba(255,50,50,0.15); border:1px solid rgba(255,50,50,0.3); border-radius:12px; color:rgba(255,150,150,0.9); font-size:15px;">
                        ✗ Kamar Sudah Penuh
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection
