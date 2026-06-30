<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    public function create(int $pemesananId)
    {
        $pemesanan = Pemesanan::with('kost')
            ->where('pengguna_id', Auth::id())
            ->findOrFail($pemesananId);

        // Cek apakah sudah ada pembayaran
        if ($pemesanan->pembayaran) {
            return redirect()->route('pemesanan.riwayat')
                ->with('info', 'Pembayaran sudah pernah dilakukan.');
        }

        return view('pembayaran.create', compact('pemesanan'));
    }

    public function store(Request $request, int $pemesananId)
    {
        $pemesanan = Pemesanan::where('pengguna_id', Auth::id())->findOrFail($pemesananId);

        $request->validate([
            'metode'          => 'required|in:Transfer Bank,DANA,OVO,GoPay,QRIS',
            'bukti_transfer'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'metode.required'         => 'Metode pembayaran wajib dipilih!',
            'bukti_transfer.required' => 'Bukti transfer wajib diupload!',
            'bukti_transfer.image'    => 'File harus berupa gambar!',
            'bukti_transfer.max'      => 'Ukuran file maksimal 2MB!',
        ]);

        // Upload bukti
        $file = $request->file('bukti_transfer');
        $filename = 'bukti_' . $pemesananId . '_' . time() . '.' . $file->extension();
        $file->move(public_path('assets/bukti'), $filename);

        Pembayaran::create([
            'pemesanan_id'   => $pemesanan->id,
            'jumlah'         => $pemesanan->total_harga,
            'metode'         => $request->metode,
            'bukti_transfer' => $filename,
            'status'         => 'menunggu',
        ]);

        return redirect()->route('pemesanan.riwayat')
            ->with('success', 'Pembayaran berhasil dikirim! Menunggu konfirmasi admin.');
    }

    // Admin: konfirmasi pembayaran
    public function konfirmasi(int $id)
    {
        $pembayaran = Pembayaran::with('pemesanan.kost')->findOrFail($id);
        $pembayaran->update(['status' => 'dikonfirmasi']);
        $pembayaran->pemesanan->update(['status' => 'dikonfirmasi']);

        // Kurangi stok kamar
        $kost = $pembayaran->pemesanan->kost;
        $kost->decrement('stok_kamar');
        if ($kost->stok_kamar <= 0) {
            $kost->update(['status' => 'penuh', 'stok_kamar' => 0]);
        }

        return back()->with('success', 'Pembayaran dikonfirmasi!');
    }

    // Admin: tolak pembayaran
    public function tolak(Request $request, int $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->update([
            'status'         => 'ditolak',
            'catatan_admin'  => $request->catatan_admin,
        ]);
        $pembayaran->pemesanan->update(['status' => 'ditolak']);

        return back()->with('success', 'Pembayaran ditolak.');
    }
}
