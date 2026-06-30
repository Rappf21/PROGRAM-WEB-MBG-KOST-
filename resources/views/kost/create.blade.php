@extends('layouts.app')

@section('title', 'Tambah Kost — MBG')
@section('navbar-class', 'scrolled')

@section('nav-links')
    <li><a href="{{ route('home') }}">Home</a></li>
    <li><a href="{{ route('kost.index') }}">Cari Kost</a></li>
    <li><a href="{{ route('pemilik.dashboard') }}" style="color:rgb(139,90,43)">Dashboard Saya</a></li>
    <li>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit" style="background:none;border:none;color:white;cursor:pointer;font:inherit;font-size:20px;">Logout</button>
        </form>
    </li>
@endsection

@section('content')
<div style="padding-top:100px; min-height:100vh; padding-bottom:60px;">
    <div style="max-width:650px; margin:0 auto; padding:40px 20px;">

        <p style="color:rgba(255,255,255,0.4); font-size:13px; margin-bottom:24px;">
            <a href="{{ route('pemilik.dashboard') }}" style="color:rgba(255,255,255,0.4); text-decoration:none;">← Kembali ke dashboard</a>
        </p>

        <h1 style="color:white; font-size:26px; margin-bottom:6px;">TAMBAH KOST BARU</h1>
        <div class="about-line" style="width:60px; margin-bottom:24px;"></div>

        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom:20px;">⚠ {{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('pemilik.kost.store') }}"
              style="background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.1); border-radius:16px; padding:28px;">
            @csrf

            <div style="margin-bottom:18px;">
                <label style="color:rgba(255,255,255,0.7); font-size:13px; display:block; margin-bottom:8px;">NAMA KOST</label>
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Kost Melati Indah"
                       style="width:100%; padding:12px 16px; border-radius:10px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.4); color:white; font-size:14px;" required>
            </div>

            <div style="margin-bottom:18px;">
                <label style="color:rgba(255,255,255,0.7); font-size:13px; display:block; margin-bottom:8px;">ALAMAT</label>
                <input type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Contoh: Jl. Melati No. 12"
                       style="width:100%; padding:12px 16px; border-radius:10px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.4); color:white; font-size:14px;" required>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:18px;">
                <div>
                    <label style="color:rgba(255,255,255,0.7); font-size:13px; display:block; margin-bottom:8px;">KOTA</label>
                    <input type="text" name="kota" value="{{ old('kota') }}" placeholder="Contoh: Makassar"
                           style="width:100%; padding:12px 16px; border-radius:10px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.4); color:white; font-size:14px;" required>
                </div>
                <div>
                    <label style="color:rgba(255,255,255,0.7); font-size:13px; display:block; margin-bottom:8px;">TIPE</label>
                    <select name="tipe" style="width:100%; padding:12px 16px; border-radius:10px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.6); color:white; font-size:14px;" required>
                        <option value="" disabled selected>Pilih tipe</option>
                        <option value="Putra"  {{ old('tipe') === 'Putra'  ? 'selected' : '' }}>Putra</option>
                        <option value="Putri"  {{ old('tipe') === 'Putri'  ? 'selected' : '' }}>Putri</option>
                        <option value="Campur" {{ old('tipe') === 'Campur' ? 'selected' : '' }}>Campur</option>
                    </select>
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:14px; margin-bottom:18px;">
                <div>
                    <label style="color:rgba(255,255,255,0.7); font-size:12px; display:block; margin-bottom:8px;">HARGA/BULAN</label>
                    <input type="number" name="harga_per_bulan" value="{{ old('harga_per_bulan') }}" placeholder="500000"
                           style="width:100%; padding:12px 10px; border-radius:10px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.4); color:white; font-size:13px;" required>
                </div>
                <div>
                    <label style="color:rgba(255,255,255,0.7); font-size:12px; display:block; margin-bottom:8px;">LUAS (m²)</label>
                    <input type="number" name="luas_kamar" value="{{ old('luas_kamar') }}" placeholder="12"
                           style="width:100%; padding:12px 10px; border-radius:10px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.4); color:white; font-size:13px;" required>
                </div>
                <div>
                    <label style="color:rgba(255,255,255,0.7); font-size:12px; display:block; margin-bottom:8px;">JUMLAH KAMAR</label>
                    <input type="number" name="stok_kamar" value="{{ old('stok_kamar') }}" placeholder="5"
                           style="width:100%; padding:12px 10px; border-radius:10px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.4); color:white; font-size:13px;" required>
                </div>
            </div>

            <div style="margin-bottom:24px;">
                <label style="color:rgba(255,255,255,0.7); font-size:13px; display:block; margin-bottom:8px;">FASILITAS</label>
                <textarea name="fasilitas" rows="2" placeholder="Pisahkan dengan koma. Contoh: WiFi, AC, Kamar Mandi Dalam, Lemari"
                          style="width:100%; padding:12px 16px; border-radius:10px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.4); color:white; font-size:14px; resize:vertical;" required>{{ old('fasilitas') }}</textarea>
                <p style="color:rgba(255,255,255,0.3); font-size:11px; margin-top:4px;">Pisahkan setiap fasilitas dengan koma (,)</p>
            </div>

            <button type="submit" class="login-btn" style="width:100%; padding:14px; font-size:15px;">
                SIMPAN KOST
            </button>
        </form>

    </div>
</div>
@endsection
