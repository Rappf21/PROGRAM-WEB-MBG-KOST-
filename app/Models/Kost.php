<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kost extends Model
{
    protected $table = 'kosts';

    protected $fillable = [
        'pemilik_id', 'nama', 'alamat', 'kota', 'tipe',
        'harga_per_bulan', 'luas_kamar', 'stok_kamar',
        'fasilitas', 'foto', 'status',
    ];

    public function pemilik()
    {
        return $this->belongsTo(Pengguna::class, 'pemilik_id');
    }

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'kost_id');
    }

    public function getFasilitasArrayAttribute()
    {
        return array_map('trim', explode(',', $this->fasilitas));
    }

    public function getHargaFormatAttribute()
    {
        return 'Rp ' . number_format($this->harga_per_bulan, 0, ',', '.');
    }
}
