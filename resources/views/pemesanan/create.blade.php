@extends('layouts.app')

@section('title', 'Booking Kamar — MBG')
@section('navbar-class', 'scrolled')

@section('nav-links')
    <li><a href="{{ route('home') }}">Home</a></li>
    <li><a href="{{ route('kost.index') }}">Cari Kost</a></li>
    <li><a href="{{ route('pemesanan.riwayat') }}" style="color:rgb(139,90,43)">Pesanan Saya</a></li>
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
            <a href="{{ route('kost.show', $kost->id) }}" style="color:rgba(255,255,255,0.4); text-decoration:none;">← Kembali ke detail kost</a>
        </p>

        <h1 style="color:white; font-size:26px; margin-bottom:6px; letter-spacing:1px;">FORM BOOKING</h1>
        <div class="about-line" style="width:60px; margin-bottom:24px;"></div>

        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom:20px;">⚠ {{ $errors->first() }}</div>
        @endif

        {{-- Info Kost --}}
        <div style="background:rgba(139,90,43,0.1); border:1px solid rgba(139,90,43,0.3); border-radius:14px; padding:18px; margin-bottom:24px;">
            <p style="color:rgba(255,255,255,0.5); font-size:11px; margin-bottom:4px;">KOST YANG DIPESAN</p>
            <p style="color:white; font-size:17px; font-weight:bold;">{{ $kost->nama }}</p>
            <p style="color:rgba(255,255,255,0.5); font-size:13px;">📍 {{ $kost->alamat }}, {{ $kost->kota }}</p>
            <p style="color:rgb(139,90,43); font-size:18px; font-weight:bold; margin-top:8px;">{{ $kost->harga_format }} <span style="color:rgba(255,255,255,0.4); font-size:12px; font-weight:normal;">/ bulan</span></p>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('pemesanan.store', $kost->id) }}" id="form-booking"
              style="background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.1); border-radius:16px; padding:28px;">
            @csrf

            {{-- Hidden input untuk tentukan aksi --}}
            <input type="hidden" name="aksi" id="input-aksi" value="booking_saja">

            <div style="margin-bottom:20px;">
                <label style="color:rgba(255,255,255,0.7); font-size:13px; display:block; margin-bottom:8px;">📅 TANGGAL MASUK</label>
                <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk') }}"
                       min="{{ date('Y-m-d') }}"
                       style="width:100%; padding:12px 16px; border-radius:10px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.4); color:white; font-size:14px;" required>
            </div>

            <div style="margin-bottom:20px;">
                <label style="color:rgba(255,255,255,0.7); font-size:13px; display:block; margin-bottom:8px;">⏱ DURASI SEWA (BULAN)</label>
                <input type="number" name="durasi_bulan" id="durasi" value="{{ old('durasi_bulan', 1) }}"
                       min="1" max="24"
                       style="width:100%; padding:12px 16px; border-radius:10px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.4); color:white; font-size:14px;" required>
                <p style="color:rgba(255,255,255,0.3); font-size:11px; margin-top:4px;">Minimal 1 bulan, maksimal 24 bulan</p>
            </div>

            {{-- Total Harga --}}
            <div style="background:rgba(255,255,255,0.06); border-radius:10px; padding:16px; margin-bottom:20px;">
                <p style="color:rgba(255,255,255,0.5); font-size:12px; margin-bottom:4px;">ESTIMASI TOTAL HARGA</p>
                <p id="total-harga" style="color:rgb(139,90,43); font-size:22px; font-weight:bold;">{{ $kost->harga_format }}</p>
                <p style="color:rgba(255,255,255,0.3); font-size:11px;" id="detail-harga">
                    Rp {{ number_format($kost->harga_per_bulan, 0, ',', '.') }} × 1 bulan
                </p>
            </div>

            <div style="margin-bottom:24px;">
                <label style="color:rgba(255,255,255,0.7); font-size:13px; display:block; margin-bottom:8px;">📝 CATATAN (OPSIONAL)</label>
                <textarea name="catatan" rows="3" placeholder="Contoh: Minta kamar lantai 2, dll."
                          style="width:100%; padding:12px 16px; border-radius:10px; border:1px solid rgba(255,255,255,0.2); background:rgba(0,0,0,0.4); color:white; font-size:14px; resize:vertical;">{{ old('catatan') }}</textarea>
            </div>

            {{-- 2 Tombol Pilihan --}}
            <div style="display:flex; flex-direction:column; gap:10px;">
                <button type="submit" onclick="document.getElementById('input-aksi').value='booking_saja'"
                        style="width:100%; padding:14px; font-size:15px; letter-spacing:0.5px; border-radius:12px; border:2px solid rgb(139,90,43); background:transparent; color:rgb(200,160,120); cursor:pointer; font-family:'Lora',serif;">
                    📋 BOOKING SAJA (Bayar Nanti)
                </button>

                <button type="submit" onclick="document.getElementById('input-aksi').value='booking_bayar'"
                        class="login-btn" style="width:100%; padding:14px; font-size:15px; letter-spacing:0.5px;">
                    💳 BOOKING + BAYAR LANGSUNG
                </button>
            </div>

            <p style="text-align:center; color:rgba(255,255,255,0.35); font-size:12px; margin-top:14px;">
                Pilih "Booking Saja" jika ingin mengamankan kamar dulu dan bayar di lain waktu
            </p>
        </form>

    </div>
</div>
@endsection

@push('scripts')
<script>
const harga = {{ $kost->harga_per_bulan }};
const durasi = document.getElementById('durasi');
const total  = document.getElementById('total-harga');
const detail = document.getElementById('detail-harga');

function formatRupiah(n) {
    return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

durasi.addEventListener('input', function() {
    const d = parseInt(this.value) || 1;
    total.textContent  = formatRupiah(harga * d);
    detail.textContent = formatRupiah(harga) + ' × ' + d + ' bulan';
});
</script>
@endpush
