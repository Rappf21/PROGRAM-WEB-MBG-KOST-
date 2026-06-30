@extends('layouts.app')

@section('title', 'Cari Kost — MBG')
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
    @endauth
@endsection

@section('content')
<div style="padding-top:100px; min-height:100vh; padding-bottom:60px;">

    {{-- HEADER --}}
    <div style="text-align:center; padding: 40px 20px 20px;">
        <h1 style="color:white; font-size:36px; letter-spacing:2px;">CARI KOST</h1>
        <div class="about-line" style="margin:15px auto; width:80px;"></div>
        <p style="color:rgba(255,255,255,0.6); font-size:14px;">Temukan kost terbaik sesuai kebutuhanmu</p>
    </div>

    {{-- FILTER FORM --}}
    <div style="max-width:1100px; margin:0 auto 30px; padding:0 20px;">
        <form method="GET" action="{{ route('kost.index') }}" style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:16px; padding:24px;">
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:12px; align-items:end;">

                <div>
                    <label style="color:rgba(255,255,255,0.7); font-size:12px; display:block; margin-bottom:6px;">CARI</label>
                    <input type="text" name="cari" value="{{ request('cari') }}"
                           placeholder="Nama / lokasi..."
                           style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.4); color:white; font-size:13px;">
                </div>

                <div>
                    <label style="color:rgba(255,255,255,0.7); font-size:12px; display:block; margin-bottom:6px;">KOTA</label>
                    <select name="kota" style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.6); color:white; font-size:13px;">
                        <option value="">Semua Kota</option>
                        @foreach ($kota_list as $kota)
                            <option value="{{ $kota }}" {{ request('kota') == $kota ? 'selected' : '' }}>{{ $kota }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="color:rgba(255,255,255,0.7); font-size:12px; display:block; margin-bottom:6px;">TIPE</label>
                    <select name="tipe" style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.6); color:white; font-size:13px;">
                        <option value="">Semua Tipe</option>
                        <option value="Putra"  {{ request('tipe') == 'Putra'  ? 'selected' : '' }}>Putra</option>
                        <option value="Putri"  {{ request('tipe') == 'Putri'  ? 'selected' : '' }}>Putri</option>
                        <option value="Campur" {{ request('tipe') == 'Campur' ? 'selected' : '' }}>Campur</option>
                    </select>
                </div>

                <div>
                    <label style="color:rgba(255,255,255,0.7); font-size:12px; display:block; margin-bottom:6px;">HARGA MIN</label>
                    <input type="number" name="harga_min" value="{{ request('harga_min') }}"
                           placeholder="Contoh: 300000"
                           style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.4); color:white; font-size:13px;">
                </div>

                <div>
                    <label style="color:rgba(255,255,255,0.7); font-size:12px; display:block; margin-bottom:6px;">HARGA MAX</label>
                    <input type="number" name="harga_max" value="{{ request('harga_max') }}"
                           placeholder="Contoh: 1000000"
                           style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.4); color:white; font-size:13px;">
                </div>

                <div>
                    <label style="color:rgba(255,255,255,0.7); font-size:12px; display:block; margin-bottom:6px;">↕ URUTKAN</label>
                    <select name="sort" style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.6); color:white; font-size:13px;">
                        <option value="terbaru"   {{ request('sort') == 'terbaru'   ? 'selected' : '' }}>Terbaru</option>
                        <option value="harga_asc" {{ request('sort') == 'harga_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="harga_desc"{{ request('sort') == 'harga_desc'? 'selected' : '' }}>Harga Tertinggi</option>
                    </select>
                </div>

                <div style="display:flex; gap:8px;">
                    <button type="submit" class="login-btn" style="flex:1; padding:10px; border-radius:8px; font-size:13px;">
                        Cari
                    </button>
                    <a href="{{ route('kost.index') }}" style="flex:1; padding:10px; border-radius:8px; font-size:13px; background:rgba(255,255,255,0.1); color:white; text-decoration:none; text-align:center; border:1px solid rgba(255,255,255,0.2);">
                        ✕ Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- HASIL --}}
    <div style="max-width:1100px; margin:0 auto; padding:0 20px;">

        <p style="color:rgba(255,255,255,0.5); font-size:13px; margin-bottom:20px;">
            Menampilkan {{ $kosts->total() }} kost ditemukan
        </p>

        @if ($kosts->isEmpty())
            <div style="text-align:center; padding:60px; color:rgba(255,255,255,0.4);">
                <div style="font-size:48px; margin-bottom:16px;"></div>
                <p style="font-size:18px;">Tidak ada kost yang ditemukan</p>
                <p style="font-size:13px; margin-top:8px;">Coba ubah filter pencarian</p>
            </div>
        @else
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(320px, 1fr)); gap:20px;">
                @foreach ($kosts as $kost)
                <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:16px; overflow:hidden; transition:transform 0.2s;">

                    <div style="height:160px; background:linear-gradient(135deg, rgba(139,90,43,0.3), rgba(0,0,0,0.5)); display:flex; align-items:center; justify-content:center; position:relative;">
                        <span style="font-size:48px;"></span>
                        <span style="position:absolute; top:12px; right:12px; padding:4px 12px; border-radius:20px; font-size:11px; font-weight:bold;
                            background: {{ $kost->status === 'tersedia' ? 'rgba(0,200,100,0.8)' : 'rgba(255,50,50,0.8)' }};
                            color:white;">
                            {{ $kost->status === 'tersedia' ? '✓ Tersedia' : '✗ Penuh' }}
                        </span>
                        <span style="position:absolute; top:12px; left:12px; padding:4px 12px; border-radius:20px; font-size:11px; background:rgba(0,0,0,0.6); color:white; border:1px solid rgba(255,255,255,0.2);">
                            {{ $kost->tipe }}
                        </span>
                    </div>

                    <div style="padding:18px;">
                        <h3 style="color:white; font-size:16px; margin-bottom:6px;">{{ $kost->nama }}</h3>
                        <p style="color:rgba(255,255,255,0.5); font-size:12px; margin-bottom:4px;">📍 {{ $kost->alamat }}, {{ $kost->kota }}</p>
                        <p style="color:rgba(255,255,255,0.4); font-size:12px; margin-bottom:12px;">📐 {{ $kost->luas_kamar }} m² · {{ $kost->stok_kamar }} kamar tersedia</p>

                        <div style="display:flex; flex-wrap:wrap; gap:4px; margin-bottom:14px;">
                            @foreach (array_slice($kost->fasilitas_array, 0, 3) as $fas)
                                <span style="padding:3px 8px; background:rgba(255,255,255,0.08); border-radius:4px; font-size:11px; color:rgba(255,255,255,0.6);">{{ trim($fas) }}</span>
                            @endforeach
                            @if (count($kost->fasilitas_array) > 3)
                                <span style="padding:3px 8px; background:rgba(139,90,43,0.2); border-radius:4px; font-size:11px; color:rgba(220,180,140,0.9);">+{{ count($kost->fasilitas_array) - 3 }} lagi</span>
                            @endif
                        </div>

                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <div>
                                <p style="color:white; font-size:18px; font-weight:bold;">{{ $kost->harga_format }}</p>
                                <p style="color:white; font-size:11px;">per bulan</p>
                            </div>
                            <a href="{{ route('kost.show', $kost->id) }}"
                               style="padding:8px 18px; background:rgb(139,90,43); color:white; border-radius:8px; text-decoration:none; font-size:13px;">
                                Detail →
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div style="margin-top:30px; display:flex; justify-content:center;">
                {{ $kosts->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
