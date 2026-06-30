@extends('layouts.app')

@section('title', 'Management Informasi Kost — MBG')

@section('nav-links')
    <li><a href="{{ route('home') }}" style="color:rgb(139,90,43)">Home</a></li>
    <li><a href="{{ route('kost.index') }}">Cari Kost</a></li>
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

@push('head')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
@endpush

@section('content')

<!-- HOME SECTION -->
<div class="container" id="home">
    <header id="tagline">
        <h1>Management <br>Informasi Kost</h1>
    </header>

    <div class="latar-logo" id="latar">
        <img src="{{ asset('assets/logo.png') }}" alt="MBG Logo">
    </div>

    <header id="paragraf">
        <p>Cari kost dengan mudah dan praktis,<br>
           dengan menyediakan fasilitas bagus tapi murah<br>
           serta lokasi yang strategis.</p>
        <a href="#about">
            <button class="button-cari">Selengkapnya</button>
        </a>
    </header>
</div>

<!-- ABOUT SECTION -->
<div class="about-section" id="about">
    <div class="about-content">
        <h2 class="about-title">Tentang Kami</h2>
        <div class="about-line"></div>
        <p class="about-text">
            Pertumbuhan jumlah mahasiswa, pekerja, dan pendatang di kota-kota besar menyebabkan meningkatnya
            kebutuhan akan tempat tinggal sementara seperti rumah kost.
        </p>
        <p class="about-text">
            Pemilik kost sering mengalami kesulitan dalam mengelola data kamar, penghuni, serta pencatatan
            pembayaran sewa secara manual.
        </p>
        <p class="about-text">
            Dengan berkembangnya teknologi informasi dan sistem pembayaran digital, kami hadir untuk membantu proses
            pencarian, pemesanan, dan pengelolaan kost secara lebih efisien.
        </p>
        <div class="about-cards">

            {{-- Card Cari Kost --}}
            <a href="{{ route('kost.index') }}" style="text-decoration:none; color:inherit;">
                <div class="about-card">
                    <span class="about-icon">🏠</span>
                    <h3>Cari Kost</h3>
                    <p>Temukan kost impianmu <br> dengan mudah dan cepat</p>
                </div>
            </a>

            {{-- Card Kelola Data: arahkan sesuai role --}}
            @php
                $kelolaUrl = route('login');
                if (Auth::check()) {
                    $kelolaUrl = match(Auth::user()->role) {
                        'admin'   => route('dashboard'),
                        'pemilik' => route('pemilik.dashboard'),
                        default   => route('pemesanan.riwayat'),
                    };
                }
            @endphp
            <a href="{{ $kelolaUrl }}" style="text-decoration:none; color:inherit;">
                <div class="about-card">
                    <span class="about-icon">📄</span>
                    <h3>Kelola Data</h3>
                    <p>Pengelolaan data kamar dan <br> penghuni lebih efisien</p>
                </div>
            </a>

            {{-- Card Bayar Digital --}}
            <a href="{{ Auth::check() ? route('pemesanan.riwayat') : route('login') }}" style="text-decoration:none; color:inherit;">
                <div class="about-card">
                    <span class="about-icon">💳</span>
                    <h3>Bayar Digital</h3>
                    <p>Pembayaran sewa lebih mudah <br> dan tercatat otomatis</p>
                </div>
            </a>

        </div>
    </div>
</div>

<!-- CONTACT SECTION -->
<div class="contact-section" id="contact">
    <div class="contact">
        <a href="" target="_blank" class="icon-contact"><i class="fab fa-github"></i></a>
        <a href="https://open.spotify.com/user/31br7txsks43rtw2uphk5eptpixm" target="_blank" class="icon-contact"><i class="fab fa-spotify"></i></a>
        <a href="https://discord.gg/A9Pk7gJt9e" target="_blank" class="icon-contact"><i class="fab fa-discord"></i></a>
        <a href="https://youtube.com/@kodokanomali21" target="_blank" class="icon-contact"><i class="fab fa-youtube"></i></a>
        <a href="https://www.instagram.com/rappicture21_" target="_blank" class="icon-contact"><i class="fab fa-instagram"></i></a>
        <a href="https://www.tiktok.com/@rapp2139" target="_blank" class="icon-contact"><i class="fab fa-tiktok"></i></a>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $(window).on('scroll', function () {
        var scrollTop = $(this).scrollTop();
        if (scrollTop > 50) {
            $('.navbar').addClass('scrolled');
        } else {
            $('.navbar').removeClass('scrolled');
        }

        var aboutOffset = $('.about-section').offset().top;
        var windowBottom = scrollTop + $(window).height();
        if (windowBottom > aboutOffset + 100) {
            $('.about-section').addClass('visible');
        }
    });
});
</script>
@endpush
