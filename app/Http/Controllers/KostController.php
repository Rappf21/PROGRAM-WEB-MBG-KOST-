<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use Illuminate\Http\Request;

class KostController extends Controller
{
    public function index(Request $request)
    {
        $query = Kost::query();

        // Filter pencarian teks
        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->cari . '%')
                  ->orWhere('alamat', 'like', '%' . $request->cari . '%')
                  ->orWhere('kota', 'like', '%' . $request->cari . '%');
            });
        }

        // Filter kota
        if ($request->filled('kota')) {
            $query->where('kota', $request->kota);
        }

        // Filter tipe
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        // Filter harga
        if ($request->filled('harga_min')) {
            $query->where('harga_per_bulan', '>=', $request->harga_min);
        }
        if ($request->filled('harga_max')) {
            $query->where('harga_per_bulan', '<=', $request->harga_max);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Sort
        $sort = $request->get('sort', 'terbaru');
        match ($sort) {
            'harga_asc'  => $query->orderBy('harga_per_bulan', 'asc'),
            'harga_desc' => $query->orderBy('harga_per_bulan', 'desc'),
            default      => $query->latest(),
        };

        $kosts = $query->paginate(6)->withQueryString();
        $kota_list = Kost::distinct()->pluck('kota');

        return view('kost.index', compact('kosts', 'kota_list'));
    }

    public function show(int $id)
    {
        $kost = Kost::findOrFail($id);
        return view('kost.show', compact('kost'));
    }
}
