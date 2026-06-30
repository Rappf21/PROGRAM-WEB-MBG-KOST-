@extends('layouts.app')

@section('title', 'Pembayaran — MBG')
@section('navbar-class', 'scrolled')

@section('nav-links')
    <li><a href="{{ route('home') }}">Home</a></li>
    <li><a href="{{ route('kost.index') }}">Cari Kost</a></li>
    <li><a href="{{ route('pemesanan.riwayat') }}" style="color:rgb(255,0,21)">Pesanan Saya</a></li>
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
            <a href="{{ route('pemesanan.riwayat') }}" style="color:rgba(255,255,255,0.4); text-decoration:none;">← Kembali ke pesanan saya</a>
        </p>

        <h1 style="color:white; font-size:26px; margin-bottom:6px; letter-spacing:1px;">PEMBAYARAN</h1>
        <div class="about-line" style="width:60px; margin-bottom:24px;"></div>

        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom:20px;">⚠ {{ $errors->first() }}</div>
        @endif

        {{-- Ringkasan Pesanan --}}
        <div style="background:rgba(255,0,21,0.08); border:1px solid rgba(255,0,21,0.25); border-radius:14px; padding:20px; margin-bottom:24px;">
            <p style="color:rgba(255,255,255,0.5); font-size:11px; margin-bottom:10px; letter-spacing:1px;">RINGKASAN PESANAN</p>
            <p style="color:white; font-size:17px; font-weight:bold; margin-bottom:4px;">{{ $pemesanan->kost->nama }}</p>
            <p style="color:rgba(255,255,255,0.5); font-size:13px; margin-bottom:4px;">📍 {{ $pemesanan->kost->kota }}</p>
            <p style="color:rgba(255,255,255,0.5); font-size:13px; margin-bottom:4px;">📅 Masuk: {{ $pemesanan->tanggal_masuk->format('d M Y') }}</p>
            <p style="color:rgba(255,255,255,0.5); font-size:13px; margin-bottom:12px;">⏱ Durasi: {{ $pemesanan->durasi_bulan }} bulan</p>
            <div style="border-top:1px solid rgba(255,255,255,0.1); padding-top:12px;">
                <p style="color:rgba(255,255,255,0.4); font-size:12px;">TOTAL YANG HARUS DIBAYAR</p>
                <p style="color:rgb(255,0,21); font-size:26px; font-weight:bold;">{{ $pemesanan->total_format }}</p>
            </div>
        </div>

        {{-- Form Pembayaran --}}
        <form method="POST" action="{{ route('pembayaran.store', $pemesanan->id) }}"
              enctype="multipart/form-data"
              style="background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.1); border-radius:16px; padding:28px;">
            @csrf

            {{-- Pilih Metode --}}
            <div style="margin-bottom:24px;">
                <label style="color:rgba(255,255,255,0.7); font-size:13px; display:block; margin-bottom:12px;">💳 PILIH METODE PEMBAYARAN</label>
                <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(130px,1fr)); gap:10px;">
                    @foreach (['Transfer Bank', 'DANA', 'OVO', 'GoPay', 'QRIS'] as $metode)
                    @php
                        $icon = match($metode) {
                            'Transfer Bank' => '',
                            'DANA'  => '',
                            'OVO'   => '',
                            'GoPay' => '',
                            'QRIS'  => '',
                        };
                    @endphp
                    <label style="cursor:pointer;">
                        <input type="radio" name="metode" value="{{ $metode }}"
                               {{ old('metode') == $metode ? 'checked' : '' }}
                               style="display:none;" class="metode-radio">
                        <div class="metode-card" data-metode="{{ $metode }}"
                             style="padding:14px 10px; border:2px solid rgba(255,255,255,0.15); border-radius:10px; text-align:center; transition:all 0.2s; background:rgba(0,0,0,0.3);">
                            <div style="font-size:22px; margin-bottom:4px;">{{ $icon }}</div>
                            <div style="color:white; font-size:12px; font-weight:bold;">{{ $metode }}</div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Info Rekening (muncul sesuai metode) --}}
            <div id="info-pembayaran" style="background:rgba(255,255,255,0.06); border-radius:10px; padding:16px; margin-bottom:20px; display:none;">
                <p style="color:rgba(255,255,255,0.5); font-size:11px; margin-bottom:8px; letter-spacing:1px;">INFORMASI PEMBAYARAN</p>
                <p id="info-teks" style="color:white; font-size:14px; line-height:1.8;"></p>
            </div>

            {{-- Upload Bukti --}}
            <div style="margin-bottom:24px;">
                <label style="color:rgba(255,255,255,0.7); font-size:13px; display:block; margin-bottom:8px;">📎 UPLOAD BUKTI TRANSFER</label>
                <input type="file" name="bukti_transfer" accept="image/*" id="bukti-input"
                       style="display:none;" onchange="previewBukti(this)">
                <div onclick="document.getElementById('bukti-input').click()"
                     style="border:2px dashed rgba(255,255,255,0.2); border-radius:10px; padding:30px; text-align:center; cursor:pointer; transition:border-color 0.2s;"
                     onmouseover="this.style.borderColor='rgba(255,0,21,0.5)'"
                     onmouseout="this.style.borderColor='rgba(255,255,255,0.2)'">
                    <div id="preview-area">
                        <p style="font-size:32px; margin-bottom:8px;"></p>
                        <p style="color:rgba(255,255,255,0.5); font-size:13px;">Klik untuk upload foto bukti transfer</p>
                        <p style="color:rgba(255,255,255,0.3); font-size:11px; margin-top:4px;">JPG, PNG — Maks. 2MB</p>
                    </div>
                    <img id="preview-img" src="" style="display:none; max-height:180px; border-radius:8px; margin:0 auto;">
                </div>
            </div>

            <button type="submit" class="login-btn" style="width:100%; padding:14px; font-size:15px; letter-spacing:1px;">
                KIRIM PEMBAYARAN ✓
            </button>
        </form>

    </div>
</div>
@endsection

@push('scripts')
<script>
const infoMap = {
    'Transfer Bank': 'Bank BRI\nNo. Rekening: 7538-0101-8708-533\nA.N: Management Informasi Kost',
    'DANA':  'No. DANA: 0826-5673-3527\nA.N: Management Informasi Kost',
    'OVO':   'No. OVO: 0826-5673-3527\nA.N: Management Informasi Kost',
    'GoPay': 'No. GoPay: 0826-5673-3527\nA.N: Management Informasi Kost',
    'QRIS':  'Scan QR Code belum tersedia \n hubungi admin untuk mendapatkan QR.',
};

document.querySelectorAll('.metode-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.metode-card').forEach(card => {
            card.style.border = '2px solid rgba(255,255,255,0.15)';
            card.style.background = 'rgba(0,0,0,0.3)';
        });
        const card = document.querySelector(`.metode-card[data-metode="${this.value}"]`);
        card.style.border = '2px solid rgb(255,0,21)';
        card.style.background = 'rgba(255,0,21,0.15)';

        const info = document.getElementById('info-pembayaran');
        const teks = document.getElementById('info-teks');
        info.style.display = 'block';
        teks.innerHTML = infoMap[this.value].replace(/\n/g, '<br>');
    });
});

// Restore pilihan lama
const oldMetode = "{{ old('metode') }}";
if (oldMetode) {
    const r = document.querySelector(`.metode-radio[value="${oldMetode}"]`);
    if (r) { r.checked = true; r.dispatchEvent(new Event('change')); }
}

function previewBukti(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('preview-area').style.display = 'none';
            const img = document.getElementById('preview-img');
            img.src = e.target.result;
            img.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
