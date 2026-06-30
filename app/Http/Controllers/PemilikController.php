<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PemilikController extends Controller
{
    // ── Dashboard: ringkasan kost & booking milik sendiri ──
    public function dashboard()
    {
        $kosts = Kost::where('pemilik_id', Auth::id())->latest()->get();
        $kostIds = $kosts->pluck('id');

        $bookingList = Pemesanan::with(['kost', 'pengguna', 'pembayaran'])
            ->whereIn('kost_id', $kostIds)
            ->latest()
            ->get();

        $pembayaranList = Pembayaran::with(['pemesanan.kost', 'pemesanan.pengguna'])
            ->whereHas('pemesanan', function ($q) use ($kostIds) {
                $q->whereIn('kost_id', $kostIds);
            })
            ->latest()
            ->get();

        $totalKost     = $kosts->count();
        $totalBooking  = $bookingList->count();
        $totalMenunggu = $bookingList->where('status', 'menunggu')->count();

        return view('dashboard.pemilik', compact(
            'kosts', 'bookingList', 'pembayaranList',
            'totalKost', 'totalBooking', 'totalMenunggu'
        ));
    }

    // ── Form tambah kost baru ──
    public function create()
    {
        return view('kost.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'             => 'required|string|max:150',
            'alamat'           => 'required|string|max:255',
            'kota'             => 'required|string|max:100',
            'tipe'             => 'required|in:Putra,Putri,Campur',
            'harga_per_bulan'  => 'required|integer|min:0',
            'luas_kamar'       => 'required|integer|min:1',
            'stok_kamar'       => 'required|integer|min:0',
            'fasilitas'        => 'required|string',
        ], [
            'nama.required'             => 'Nama kost wajib diisi!',
            'alamat.required'           => 'Alamat wajib diisi!',
            'kota.required'             => 'Kota wajib diisi!',
            'tipe.required'             => 'Tipe kost wajib dipilih!',
            'harga_per_bulan.required'  => 'Harga wajib diisi!',
            'luas_kamar.required'       => 'Luas kamar wajib diisi!',
            'stok_kamar.required'       => 'Jumlah kamar wajib diisi!',
            'fasilitas.required'        => 'Fasilitas wajib diisi (pisahkan dengan koma)!',
        ]);

        Kost::create([
            'pemilik_id'      => Auth::id(),
            'nama'            => $request->nama,
            'alamat'          => $request->alamat,
            'kota'            => $request->kota,
            'tipe'            => $request->tipe,
            'harga_per_bulan' => $request->harga_per_bulan,
            'luas_kamar'      => $request->luas_kamar,
            'stok_kamar'      => $request->stok_kamar,
            'fasilitas'       => $request->fasilitas,
            'status'          => $request->stok_kamar > 0 ? 'tersedia' : 'penuh',
        ]);

        return redirect()->route('pemilik.dashboard')->with('success', 'Kost baru berhasil ditambahkan!');
    }

    // ── Form edit kost ──
    public function edit(int $id)
    {
        $kost = Kost::where('pemilik_id', Auth::id())->findOrFail($id);
        return view('kost.edit', compact('kost'));
    }

    public function update(Request $request, int $id)
    {
        $kost = Kost::where('pemilik_id', Auth::id())->findOrFail($id);

        $request->validate([
            'nama'             => 'required|string|max:150',
            'alamat'           => 'required|string|max:255',
            'kota'             => 'required|string|max:100',
            'tipe'             => 'required|in:Putra,Putri,Campur',
            'harga_per_bulan'  => 'required|integer|min:0',
            'luas_kamar'       => 'required|integer|min:1',
            'stok_kamar'       => 'required|integer|min:0',
            'fasilitas'        => 'required|string',
        ]);

        $kost->update([
            'nama'            => $request->nama,
            'alamat'          => $request->alamat,
            'kota'            => $request->kota,
            'tipe'            => $request->tipe,
            'harga_per_bulan' => $request->harga_per_bulan,
            'luas_kamar'      => $request->luas_kamar,
            'stok_kamar'      => $request->stok_kamar,
            'fasilitas'       => $request->fasilitas,
            'status'          => $request->stok_kamar > 0 ? 'tersedia' : 'penuh',
        ]);

        return redirect()->route('pemilik.dashboard')->with('success', 'Data kost berhasil diperbarui!');
    }

    // ── Hapus kost ──
    public function destroy(int $id)
    {
        $kost = Kost::where('pemilik_id', Auth::id())->findOrFail($id);
        $kost->delete();

        return redirect()->route('pemilik.dashboard')->with('success', 'Kost berhasil dihapus.');
    }

    // ── Konfirmasi booking (pemesanan) untuk kost miliknya ──
    public function konfirmasiBooking(int $id)
    {
        $pemesanan = Pemesanan::whereHas('kost', function ($q) {
            $q->where('pemilik_id', Auth::id());
        })->findOrFail($id);

        $pemesanan->update(['status' => 'dikonfirmasi']);

        return back()->with('success', 'Booking berhasil dikonfirmasi.');
    }

    public function tolakBooking(int $id)
    {
        $pemesanan = Pemesanan::whereHas('kost', function ($q) {
            $q->where('pemilik_id', Auth::id());
        })->findOrFail($id);

        $pemesanan->update(['status' => 'ditolak']);

        return back()->with('success', 'Booking ditolak.');
    }

    // ── Konfirmasi pembayaran untuk kost miliknya ──
    public function konfirmasiPembayaran(int $id)
    {
        $pembayaran = Pembayaran::with('pemesanan.kost')
            ->whereHas('pemesanan.kost', function ($q) {
                $q->where('pemilik_id', Auth::id());
            })->findOrFail($id);

        $pembayaran->update(['status' => 'dikonfirmasi']);
        $pembayaran->pemesanan->update(['status' => 'dikonfirmasi']);

        // Kurangi stok kamar (baru sekarang, setelah dikonfirmasi)
        $kost = $pembayaran->pemesanan->kost;
        $kost->decrement('stok_kamar');
        if ($kost->stok_kamar <= 0) {
            $kost->update(['status' => 'penuh', 'stok_kamar' => 0]);
        }

        return back()->with('success', 'Pembayaran dikonfirmasi! Stok kamar telah diperbarui.');
    }

    public function tolakPembayaran(Request $request, int $id)
    {
        $pembayaran = Pembayaran::whereHas('pemesanan.kost', function ($q) {
            $q->where('pemilik_id', Auth::id());
        })->findOrFail($id);

        $pembayaran->update([
            'status'        => 'ditolak',
            'catatan_admin' => $request->catatan_admin ?? 'Bukti pembayaran tidak valid',
        ]);
        $pembayaran->pemesanan->update(['status' => 'ditolak']);

        return back()->with('success', 'Pembayaran ditolak.');
    }
}
