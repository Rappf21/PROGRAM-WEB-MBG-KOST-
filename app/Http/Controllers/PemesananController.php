<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PemesananController extends Controller
{
    public function create(int $kostId)
    {
        // Belum login -> redirect ke login, lalu balik lagi ke sini setelah login
        if (!Auth::check()) {
            session(['url.intended' => route('pemesanan.create', $kostId)]);
            return redirect()->route('login')
                ->with('info', 'Silakan login terlebih dahulu untuk memesan kamar.');
        }

        $kost = Kost::findOrFail($kostId);

        if ($kost->status === 'penuh') {
            return redirect()->route('kost.show', $kostId)
                ->withErrors(['pesan' => 'Kost ini sudah penuh!']);
        }

        return view('pemesanan.create', compact('kost'));
    }

    public function store(Request $request, int $kostId)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $kost = Kost::findOrFail($kostId);

        $request->validate([
            'tanggal_masuk'  => 'required|date|after_or_equal:today',
            'durasi_bulan'   => 'required|integer|min:1|max:24',
            'catatan'        => 'nullable|string|max:500',
            'aksi'           => 'required|in:booking_saja,booking_bayar',
        ], [
            'tanggal_masuk.required'       => 'Tanggal masuk wajib diisi!',
            'tanggal_masuk.after_or_equal' => 'Tanggal masuk tidak boleh di masa lalu!',
            'durasi_bulan.required'        => 'Durasi sewa wajib diisi!',
            'durasi_bulan.min'             => 'Minimal sewa 1 bulan!',
            'durasi_bulan.max'             => 'Maksimal sewa 24 bulan!',
        ]);

        $total = $kost->harga_per_bulan * $request->durasi_bulan;

        $pemesanan = Pemesanan::create([
            'pengguna_id'   => Auth::id(),
            'kost_id'       => $kost->id,
            'tanggal_masuk' => $request->tanggal_masuk,
            'durasi_bulan'  => $request->durasi_bulan,
            'total_harga'   => $total,
            'status'        => 'menunggu',
            'catatan'       => $request->catatan,
        ]);

        // Cabang berdasarkan tombol yang diklik
        if ($request->aksi === 'booking_bayar') {
            return redirect()->route('pembayaran.create', $pemesanan->id)
                ->with('success', 'Booking berhasil! Silakan lanjutkan pembayaran.');
        }

        // booking_saja -> langsung ke halaman pesanan saya
        return redirect()->route('pemesanan.riwayat')
            ->with('success', 'Booking berhasil! Kamu bisa membayar nanti dari halaman ini.');
    }

    public function riwayat()
    {
        $pemesanan = Pemesanan::with(['kost', 'pembayaran'])
            ->where('pengguna_id', Auth::id())
            ->latest()
            ->get();

        return view('pemesanan.riwayat', compact('pemesanan'));
    }

    public function batal(int $id)
    {
        $pemesanan = Pemesanan::where('pengguna_id', Auth::id())
            ->where('status', 'menunggu')
            ->findOrFail($id);

        if ($pemesanan->pembayaran) {
            $pemesanan->pembayaran->delete();
        }

        $pemesanan->delete();

        return redirect()->route('pemesanan.riwayat')
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
