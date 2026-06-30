<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    protected $fillable = [
        'pengguna_id', 'kost_id', 'tanggal_masuk',
        'durasi_bulan', 'total_harga', 'status', 'catatan',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function kost()
    {
        return $this->belongsTo(Kost::class, 'kost_id');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'pemesanan_id');
    }

    public function getTotalFormatAttribute()
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }
}
