@extends('layouts.app')

@section('title', 'Pesanan Saya — MBG')
@section('navbar-class', 'scrolled')

@section('nav-links')
    <li><a href="{{ route('home') }}">Home</a></li>
    <li><a href="{{ route('kost.index') }}">Cari Kost</a></li>
    <li><a href="{{ route('pemesanan.riwayat') }}" style="color:rgb(255,0,21)">Pesanan Saya</a></li>
    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit" style="background:none;border:none;color:white;cursor:pointer;font:inherit;font-size:20px;">Logout</button>
        </form>
    </li>
@endsection

@section('content')
<div style="padding-top:100px; min-height:100vh; padding-bottom:60px;">
    <div style="max-width:900px; margin:0 auto; padding:40px 20px;">

        <h1 style="color:white; font-size:26px; margin-bottom:6px; letter-spacing:1px;">PESANAN SAYA</h1>
        <div class="about-line" style="width:60px; margin-bottom:30px;"></div>

        @if (session('success'))
            <div class="alert alert-success" style="margin-bottom:20px;">✔ {{ session('success') }}</div>
        @endif
        @if (session('info'))
            <div class="alert alert-error" style="margin-bottom:20px;">ℹ {{ session('info') }}</div>
        @endif

        @if ($pemesanan->isEmpty())
            <div style="text-align:center; padding:60px; color:rgba(255,255,255,0.4); background:rgba(255,255,255,0.03); border-radius:16px; border:1px solid rgba(255,255,255,0.08);">
                <div style="font-size:48px; margin-bottom:16px;">📋</div>
                <p style="font-size:18px;">Belum ada pesanan</p>
                <a href="{{ route('kost.index') }}" style="display:inline-block; margin-top:16px; padding:10px 24px; background:rgb(255,0,21); color:white; border-radius:8px; text-decoration:none; font-size:14px;">
                    Cari Kost Sekarang
                </a>
            </div>
        @else
            <div style="display:flex; flex-direction:column; gap:16px;">
                @foreach ($pemesanan as $p)
                @php
                    $statusColor = match($p->status) {
                        'dikonfirmasi' => 'rgba(0,200,100,0.2)',
                        'ditolak'      => 'rgba(255,50,50,0.2)',
                        'selesai'      => 'rgba(100,100,255,0.2)',
                        default        => 'rgba(255,200,0,0.15)',
                    };
                    $statusBorder = match($p->status) {
                        'dikonfirmasi' => 'rgba(0,200,100,0.4)',
                        'ditolak'      => 'rgba(255,50,50,0.4)',
                        'selesai'      => 'rgba(100,100,255,0.4)',
                        default        => 'rgba(255,200,0,0.3)',
                    };
                    $statusLabel = match($p->status) {
                        'dikonfirmasi' => '✓ Dikonfirmasi',
                        'ditolak'      => '✗ Ditolak',
                        'selesai'      => '✔ Selesai',
                        default        => '⏳ Menunggu',
                    };
                @endphp
                <div style="background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.1); border-radius:16px; padding:22px;">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
                        <div>
                            <p style="color:white; font-size:16px; font-weight:bold;">{{ $p->kost->nama }}</p>
                            <p style="color:rgba(255,255,255,0.4); font-size:13px;">📍 {{ $p->kost->kota }} · {{ $p->durasi_bulan }} bulan · Masuk {{ $p->tanggal_masuk->format('d M Y') }}</p>
                        </div>
                        <span style="padding:5px 14px; border-radius:20px; font-size:12px; font-weight:bold; background:{{ $statusColor }}; border:1px solid {{ $statusBorder }}; color:white;">
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                        <p style="color:rgb(255,0,21); font-size:18px; font-weight:bold;">{{ $p->total_format }}</p>

                        <div style="display:flex; gap:8px; flex-wrap:wrap;">

                            {{-- Tombol bayar jika belum ada pembayaran --}}
                            @if (!$p->pembayaran && $p->status === 'menunggu')
                                <a href="{{ route('pembayaran.create', $p->id) }}"
                                   style="padding:8px 16px; background:rgb(255,0,21); color:white; border-radius:8px; text-decoration:none; font-size:13px;">
                                    💳 Bayar Sekarang
                                </a>
                            @elseif ($p->pembayaran)
                                @php
                                    $bayarLabel = match($p->pembayaran->status) {
                                        'dikonfirmasi' => '✓ Lunas',
                                        'ditolak'      => '✗ Ditolak',
                                        default        => '⏳ Menunggu Verifikasi',
                                    };
                                    $bayarColor = match($p->pembayaran->status) {
                                        'dikonfirmasi' => 'rgba(0,200,100,0.3)',
                                        'ditolak'      => 'rgba(255,50,50,0.3)',
                                        default        => 'rgba(255,200,0,0.2)',
                                    };
                                @endphp
                                <span style="padding:8px 16px; background:{{ $bayarColor }}; color:white; border-radius:8px; font-size:13px;">
                                    {{ $bayarLabel }}
                                </span>
                                @if ($p->pembayaran->status === 'ditolak')
                                    <a href="{{ route('pembayaran.create', $p->id) }}"
                                       style="padding:8px 16px; background:rgb(255,0,21); color:white; border-radius:8px; text-decoration:none; font-size:13px;">
                                        🔄 Upload Ulang
                                    </a>
                                @endif
                            @endif

                            {{-- Tombol Batalkan (hanya jika status masih menunggu) --}}
                            @if ($p->status === 'menunggu')
                                <form method="POST" action="{{ route('pemesanan.batal', $p->id) }}"
                                      onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')"
                                      style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="padding:8px 16px; background:rgba(255,50,50,0.3); color:white; border:1px solid rgba(255,50,50,0.4); border-radius:8px; cursor:pointer; font-size:13px;">
                                        ✕ Batalkan
                                    </button>
                                </form>
                            @endif

                        </div>
                    </div>

                    @if ($p->catatan)
                        <p style="color:rgba(255,255,255,0.3); font-size:12px; margin-top:10px;">📝 {{ $p->catatan }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        @endif

    </div>
</div>
@endsection
