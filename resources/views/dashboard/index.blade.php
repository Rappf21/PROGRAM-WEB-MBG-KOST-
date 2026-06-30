@extends('layouts.app')

@section('title', 'Dashboard — MBG Kost')
@section('navbar-class', 'scrolled')

@section('nav-links')
    <li><a href="{{ route('home') }}">Home</a></li>
    <li><a href="{{ route('dashboard') }}" style="color:rgb(255,0,21)">Dashboard</a></li>
    <li>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit" style="background:none;border:none;color:inherit;cursor:pointer;font:inherit;padding:0;">Logout</button>
        </form>
    </li>
@endsection

@section('content')

<div class="db-section" style="padding-top: 120px;">
    <div class="db-container">

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="alert alert-success" style="margin-bottom:20px;">✔ {{ session('success') }}</div>
        @endif
        @if ($errors->has('delete'))
            <div class="alert alert-error" style="margin-bottom:20px;">⚠ {{ $errors->first('delete') }}</div>
        @endif

        <!-- Sambutan -->
        <div class="dash-welcome">
            <div class="dash-avatar"><i class="fas fa-user-circle"></i></div>
            <div>
                <h2 class="dash-nama">Selamat datang, {{ Auth::user()->nama }}!</h2>
                <p class="dash-sub">@{{ Auth::user()->username }} · Login aktif</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <!-- Statistik -->
        <div class="stat-row">
            <div class="stat-card">
                <span class="stat-icon"><i class="fas fa-users"></i></span>
                <div>
                    <p class="stat-value">{{ $total }}</p>
                    <p class="stat-label">Total Pengguna</p>
                </div>
            </div>
            <div class="stat-card">
                <span class="stat-icon" style="color:#80b3ff"><i class="fas fa-mars"></i></span>
                <div>
                    <p class="stat-value">{{ $lakiLaki }}</p>
                    <p class="stat-label">Laki-laki</p>
                </div>
            </div>
            <div class="stat-card">
                <span class="stat-icon" style="color:#ff80b3"><i class="fas fa-venus"></i></span>
                <div>
                    <p class="stat-value">{{ $perempuan }}</p>
                    <p class="stat-label">Perempuan</p>
                </div>
            </div>
        </div>

        <!-- Tabel Database -->
        <div class="db-header" style="margin-top:40px;">
            <h2 class="db-title"><i class="fas fa-database"></i> DATA PENGGUNA TERDAFTAR</h2>
            <div class="about-line"></div>
            <p class="db-count">Total: {{ $total }} pengguna terdaftar</p>
        </div>

        <div class="db-table-wrapper">
            <table class="db-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Gender</th>
                        <th>Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($total === 0)
                        <tr class="db-empty-row">
                            <td colspan="8">Belum ada data pengguna terdaftar</td>
                        </tr>
                    @else
                        @foreach ($pengguna as $i => $user)
                            <tr {{ $user->id == Auth::id() ? 'class=row-aktif' : '' }}>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    {{ $user->nama }}
                                    @if ($user->id == Auth::id())
                                        <span class="badge-kamu">Kamu</span>
                                    @endif
                                </td>
                                <td>@{{ $user->username }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->telepon }}</td>
                                <td>
                                    <span class="gender-badge {{ $user->gender === 'Laki-laki' ? 'badge-male' : 'badge-female' }}">
                                        {{ $user->gender }}
                                    </span>
                                </td>
                                <td>{{ $user->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    @if ($user->id != Auth::id())
                                        <form method="POST"
                                              action="{{ route('dashboard.destroy', $user->id) }}"
                                              onsubmit="return confirm('Hapus pengguna {{ addslashes($user->nama) }}?')"
                                              style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span style="color:rgba(255,255,255,0.2);font-size:12px;">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Tombol Tambah -->
        <div style="margin-top:30px; text-align:center;">
            <a href="{{ route('register') }}" class="login-btn"
               style="display:inline-block;padding:12px 35px;text-decoration:none;border-radius:12px;">
                <i class="fas fa-user-plus"></i> Daftarkan Pengguna Baru
            </a>
            {{--
    Tambahkan blok ini di resources/views/dashboard/index.blade.php
    SEBELUM bagian "MANAJEMEN PEMBAYARAN" (atau setelah tabel pengguna)
--}}

<div style="margin-top:50px;">
    <h2 class="db-title"><i class="fas fa-clipboard-list"></i> SEMUA BOOKING (SELURUH KOST)</h2>
    <div class="about-line"></div>

    @if ($bookingList->isEmpty())
        <p style="color:rgba(255,255,255,0.4); text-align:center; padding:30px;">Belum ada booking.</p>
    @else
        <div class="db-table-wrapper" style="margin-top:20px;">
            <table class="db-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pemesan</th>
                        <th>Kost</th>
                        <th>Pemilik</th>
                        <th>Tgl Masuk</th>
                        <th>Durasi</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Bayar</th>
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
                        <td>{{ $b->kost->pemilik->nama ?? '-' }}</td>
                        <td>{{ $b->tanggal_masuk->format('d M Y') }}</td>
                        <td>{{ $b->durasi_bulan }} bulan</td>
                        <td>{{ $b->total_format }}</td>
                        <td>
                            <span style="padding:3px 10px; border-radius:12px; font-size:11px; background:{{ $statusColor }}; color:white;">
                                {{ ucfirst($b->status) }}
                            </span>
                        </td>
                        <td>
                            @if ($b->pembayaran)
                                <span style="font-size:11px; color:rgba(255,255,255,0.6);">{{ ucfirst($b->pembayaran->status) }}</span>
                            @else
                                <span style="font-size:11px; color:rgba(255,255,255,0.3);">Belum bayar</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

            <div style="margin-top:50px;">
    <h2 class="db-title"><i class="fas fa-credit-card"></i> MANAJEMEN PEMBAYARAN</h2>
    <div class="about-line"></div>

    @if ($pembayaranList->isEmpty())
        <p style="color:rgba(255,255,255,0.4); text-align:center; padding:30px;">Belum ada pembayaran masuk.</p>
    @else
        <div style="overflow-x:auto; margin-top:20px;">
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
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $bayar->pemesanan->pengguna->nama }}</td>
                        <td>{{ $bayar->pemesanan->kost->nama }}</td>
                        <td>{{ $bayar->metode }}</td>
                        <td>{{ $bayar->jumlah_format }}</td>
                        <td>
                            @if ($bayar->bukti_transfer)
                                <a href="{{ asset('assets/bukti/' . $bayar->bukti_transfer) }}" target="_blank"
                                   style="color:rgb(255,0,21); font-size:12px;">Lihat Bukti</a>
                            @else
                                <span style="color:rgba(255,255,255,0.3); font-size:12px;">-</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $warna = match($bayar->status) {
                                    'dikonfirmasi' => 'rgba(0,200,100,0.3)',
                                    'ditolak'      => 'rgba(255,50,50,0.3)',
                                    default        => 'rgba(255,200,0,0.2)',
                                };
                            @endphp
                            <span style="padding:3px 10px; border-radius:12px; font-size:11px; background:{{ $warna }}; color:white;">
                                {{ ucfirst($bayar->status) }}
                            </span>
                        </td>
                        <td>
                            @if ($bayar->status === 'menunggu')
                                <form method="POST" action="{{ route('pembayaran.konfirmasi', $bayar->id) }}" style="display:inline">
                                    @csrf
                                    <button type="submit" style="padding:4px 10px; background:rgba(0,200,100,0.3); color:white; border:none; border-radius:6px; cursor:pointer; font-size:11px; margin-right:4px;">
                                        ✓ Konfirmasi
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('pembayaran.tolak', $bayar->id) }}" style="display:inline"
                                      onsubmit="return confirm('Tolak pembayaran ini?')">
                                    @csrf
                                    <input type="hidden" name="catatan_admin" value="Bukti tidak valid">
                                    <button type="submit" style="padding:4px 10px; background:rgba(255,50,50,0.3); color:white; border:none; border-radius:6px; cursor:pointer; font-size:11px;">
                                        ✗ Tolak
                                    </button>
                                </form>
                            @else
                                <span style="color:rgba(255,255,255,0.2); font-size:11px;">—</span>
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

    </div>
    
</div>

@endsection
