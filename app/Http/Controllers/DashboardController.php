<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $pengguna = Pengguna::orderBy('created_at', 'desc')->get();
        $total     = $pengguna->count();
        $lakiLaki  = $pengguna->where('gender', 'Laki-laki')->count();
        $perempuan = $pengguna->where('gender', 'Perempuan')->count();

        $pembayaranList = Pembayaran::with(['pemesanan.kost', 'pemesanan.pengguna'])
            ->latest()->get();

        // Semua booking dari semua kost (untuk admin)
        $bookingList = Pemesanan::with(['kost', 'pengguna', 'pembayaran'])
            ->latest()->get();

        return view('dashboard.index', compact(
            'pengguna', 'total', 'lakiLaki', 'perempuan', 'pembayaranList', 'bookingList'
        ));
    }

    public function destroy(int $id)
    {
        if ($id === Auth::id()) {
            return back()->withErrors(['delete' => 'Tidak dapat menghapus akun sendiri!']);
        }

        $pengguna = Pengguna::findOrFail($id);
        $pengguna->delete();

        return redirect()->route('dashboard')->with('success', 'Pengguna berhasil dihapus.');
    }

    public function updateRole(Request $request, int $id)
    {
        $request->validate([
            'role' => 'required|in:admin,pemilik,pengguna',
        ]);

        if ($id === Auth::id()) {
            return back()->withErrors(['role' => 'Tidak dapat mengubah role diri sendiri!']);
        }

        $pengguna = Pengguna::findOrFail($id);
        $pengguna->update(['role' => $request->role]);

        return back()->with('success', 'Role pengguna berhasil diubah.');
    }
}
