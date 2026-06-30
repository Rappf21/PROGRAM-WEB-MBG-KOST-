@extends('layouts.app')

@section('title', 'Dashboard Pemilik — MBG Kost')
@section('navbar-class', 'scrolled')

@section('nav-links')
    <li><a href="{{ route('home') }}">Home</a></li>
    <li><a href="{{ route('kost.index') }}">Cari Kost</a></li>
    <li><a href="{{ route('pemilik.dashboard') }}" style="color:white; font-weight:bold;">Dashboard Saya</a></li>
    <li>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit" style="background:none;border:none;color:white;cursor:pointer;font:inherit;font-size:20px;">Logout</button>
        </form>
    </li>
@endsection

@section('content')
<div class="db-section" style="padding-top:120px;">
    <div class="db-container">

        @if (session('success'))
            <div class="alert alert-success" style="margin-bottom:20px;">✔ {{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom:20px;">⚠ {{ $errors->first() }}</div>
        @endif

        {{-- Sambutan --}}
        <div class="dash-welcome">
            <div class="dash-avatar"><i class="fas fa-home"></i></div>
            <div>
                <h2 class="dash-nama">Dashboard Pemilik Kost</h2>
                <p class="dash-sub">Selamat datang, {{ Auth::user()->nama }}! 🏠</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        {{-- Statistik --}}
        <div class="stat-row">
            <div class="stat-card">
                <span class="stat-icon"><i class="fas fa-home"></i></span>
                <div>
                    <p class="stat-value">{{ $totalKost }}</p>
                    <p class="stat-label">Total Kost</p>
                </div>
            </div>
            <div class="stat-card">
                <span class="stat-icon" style="color:#80b3ff"><i class="fas fa-clipboard-list"></i></span>
                <div>
                    <p class="stat-value">{{ $totalBooking }}</p>
                    <p class="stat-label">Total Booking</p>
                </div>
            </div>
            <div class="stat-card">
                <span class="stat-icon" style="color:#ffcc80"><i class="fas fa-clock"></i></span>
                <div>
                    <p class="stat-value">{{ $totalMenunggu }}</p>
                    <p class="stat-label">Menunggu Konfirmasi</p>
                </div>
            </div>
        </div>

        {{-- ═══════════ KOST SAYA ═══════════ --}}
        <div style="margin-top:50px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <div>
                <h2 class="db-title"><i class="fas fa-house"></i> KOST SAYA</h2>
                <div class="about-line"></div>
            </div>
            <a href="{{ route('pemilik.kost.create') }}"
               style="padding:10px 22px; background:rgb(139,90,43); color:white; border-radius:10px; text-decoration:none; font-size:13px;">
                + Tambah Kost Baru
            </a>
        </div>

        @if ($kosts->isEmpty())
            <div style="text-align:center; padding:50px; color:white; opacity:0.6; background:rgba(255,255,255,0.03); border-radius:16px; border:1px solid rgba(255,255,255,0.08); margin-top:20px;">
                <div style="font-size:40px; margin-bottom:12px;">🏠</div>
                <p>Kamu belum punya kost yang terdaftar</p>
                <a href="{{ route('pemilik.kost.create') }}" style="display:inline-block; margin-top:14px; padding:10px 24px; background:rgb(139,90,43); color:white; border-radius:8px; text-decoration:none; font-size:13px;">
                    Tambah Kost Pertama
                </a>
            </div>
        @else
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:16px; margin-top:20px;">
                @foreach ($kosts as $kost)
                <div style="background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.1); border-radius:14px; padding:18px;">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:10px;">
                        <h3 style="color:white; font-size:15px;">{{ $kost->nama }}</h3>
                        <span style="padding:3px 10px; border-radius:12px; font-size:10px; font-weight:bold;
                            background:{{ $kost->status === 'tersedia' ? 'rgba(0,200,100,0.2)' : 'rgba(255,50,50,0.2)' }};
                            color:{{ $kost->status === 'tersedia' ? '#4ade80' : '#f87171' }};">
                            {{ $kost->status === 'tersedia' ? 'TERSEDIA' : 'PENUH' }}
                        </span>
                    </div>
                    <p style="color:white; opacity:0.7; font-size:12px; margin-bottom:6px;">📍 {{ $kost->kota }}</p>
                    <p style="color:white; font-size:16px; font-weight:bold; margin-bottom:4px;">{{ $kost->harga_format }}</p>
                    <p style="color:white; opacity:0.7; font-size:12px; margin-bottom:14px;">🚪 {{ $kost->stok_kamar }} kamar tersisa</p>

                    <div style="display:flex; gap:8px;">
                        <a href="{{ route('pemilik.kost.edit', $kost->id) }}"
                           style="flex:1; text-align:center; padding:8px; background:rgba(255,255,255,0.08); color:white; border-radius:8px; text-decoration:none; font-size:12px;">
                            ✏ Edit
                        </a>
                        <form method="POST" action="{{ route('pemilik.kost.destroy', $kost->id) }}"
                              onsubmit="return confirm('Hapus kost {{ addslashes($kost->nama) }}?')" style="flex:1;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="width:100%; padding:8px; background:rgba(255,50,50,0.15); color:#f87171; border:none; border-radius:8px; cursor:pointer; font-size:12px;">
                                🗑 Hapus
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        @endif

        {{-- ═══════════ BOOKING MASUK (BISA DIKONFIRMASI) ═══════════ --}}
        <div style="margin-top:50px;">
            <h2 class="db-title"><i class="fas fa-clipboard-list"></i> BOOKING MASUK</h2>
            <div class="about-line"></div>
        </div>

        @if ($bookingList->isEmpty())
            <p style="color:white; opacity:0.6; text-align:center; padding:30px;">Belum ada booking untuk kost kamu.</p>
        @else
            <div class="db-table-wrapper" style="margin-top:20px;">
                <table class="db-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pemesan</th>
                            <th>Kost</th>
                            <th>Tgl Masuk</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookingList as $i => $b)
                        @php
                            $statusColor = match($b->status) {
                                'dikonfirmasi' => 'rgba(0,200,100,0.2)',
                                'ditolak'      => 'rgba(255,50,50,0.2)',
                                'selesai'      => 'rgba(100,100,255,0.2)',
                                default        => 'rgba(255,200,0,0.15)',
                            };
                        @endphp
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $b->pengguna->nama }}</td>
                            <td>{{ $b->kost->nama }}</td>
                            <td>{{ $b->tanggal_masuk->format('d M Y') }}</td>
                            <td>{{ $b->durasi_bulan }} bulan</td>
                            <td>
                                <span style="padding:3px 10px; border-radius:12px; font-size:11px; background:{{ $statusColor }}; color:white;">
                                    {{ ucfirst($b->status) }}
                                </span>
                            </td>
                            <td>
                                @if ($b->status === 'menunggu')
                                    <form method="POST" action="{{ route('pemilik.booking.konfirmasi', $b->id) }}" style="display:inline">
                                        @csrf
                                        <button type="submit" style="padding:4px 10px; background:rgba(0,200,100,0.25); color:white; border:none; border-radius:6px; cursor:pointer; font-size:11px; margin-right:4px;">
                                            ✓ Konfirmasi
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('pemilik.booking.tolak', $b->id) }}" style="display:inline"
                                          onsubmit="return confirm('Tolak booking ini?')">
                                        @csrf
                                        <button type="submit" style="padding:4px 10px; background:rgba(255,50,50,0.25); color:white; border:none; border-radius:6px; cursor:pointer; font-size:11px;">
                                            ✗ Tolak
                                        </button>
                                    </form>
                                @else
                                    <span style="color:white; opacity:0.3; font-size:11px;">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- ═══════════ PEMBAYARAN MASUK (BISA DIKONFIRMASI) ═══════════ --}}
        <div style="margin-top:50px;">
            <h2 class="db-title"><i class="fas fa-credit-card"></i> PEMBAYARAN MASUK</h2>
            <div class="about-line"></div>
        </div>

        @if ($pembayaranList->isEmpty())
            <p style="color:white; opacity:0.6; text-align:center; padding:30px;">Belum ada pembayaran masuk.</p>
        @else
            <div class="db-table-wrapper" style="margin-top:20px;">
                <table class="db-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pemesan</th>
                            <th>Kost</th>
                            <th>Metode</th>
                            <th>Jumlah</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pembayaranList as $i => $bayar)
                        @php
                            $warna = match($bayar->status) {
                                'dikonfirmasi' => 'rgba(0,200,100,0.2)',
                                'ditolak'      => 'rgba(255,50,50,0.2)',
                                default        => 'rgba(255,200,0,0.15)',
                            };
                        @endphp
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $bayar->pemesanan->pengguna->nama }}</td>
                            <td>{{ $bayar->pemesanan->kost->nama }}</td>
                            <td>{{ $bayar->metode }}</td>
                            <td>{{ $bayar->jumlah_format }}</td>
                            <td>
                                @if ($bayar->bukti_transfer)
                                    <a href="{{ asset('assets/bukti/' . $bayar->bukti_transfer) }}" target="_blank"
                                       style="color:white; text-decoration:underline; font-size:12px;">Lihat Bukti</a>
                                @else
                                    <span style="color:white; opacity:0.3; font-size:12px;">-</span>
                                @endif
                            </td>
                            <td>
                                <span style="padding:3px 10px; border-radius:12px; font-size:11px; background:{{ $warna }}; color:white;">
                                    {{ ucfirst($bayar->status) }}
                                </span>
                            </td>
                            <td>
                                @if ($bayar->status === 'menunggu')
                                    <form method="POST" action="{{ route('pemilik.pembayaran.konfirmasi', $bayar->id) }}" style="display:inline">
                                        @csrf
                                        <button type="submit" style="padding:4px 10px; background:rgba(0,200,100,0.25); color:white; border:none; border-radius:6px; cursor:pointer; font-size:11px; margin-right:4px;">
                                            ✓ Konfirmasi
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('pemilik.pembayaran.tolak', $bayar->id) }}" style="display:inline"
                                          onsubmit="return confirm('Tolak pembayaran ini?')">
                                        @csrf
                                        <input type="hidden" name="catatan_admin" value="Bukti tidak valid">
                                        <button type="submit" style="padding:4px 10px; background:rgba(255,50,50,0.25); color:white; border:none; border-radius:6px; cursor:pointer; font-size:11px;">
                                            ✗ Tolak
                                        </button>
                                    </form>
                                @else
                                    <span style="color:white; opacity:0.3; font-size:11px;">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>
</div>
@endsection
