<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kosts', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('alamat', 255);
            $table->string('kota', 100);
            $table->enum('tipe', ['Putra', 'Putri', 'Campur']);
            $table->integer('harga_per_bulan');
            $table->integer('luas_kamar')->comment('m2');
            $table->integer('stok_kamar')->default(0);
            $table->text('fasilitas')->nullable();
            $table->string('foto')->nullable();
            $table->enum('status', ['tersedia', 'penuh'])->default('tersedia');
            $table->timestamps();
        });

        // Seed data kost contoh
        $kosts = [
            ['nama' => 'Kost Melati', 'alamat' => 'Jl. Melati No. 12', 'kota' => 'Makassar', 'tipe' => 'Putri', 'harga_per_bulan' => 500000, 'luas_kamar' => 12, 'stok_kamar' => 5, 'fasilitas' => 'WiFi, AC, Kamar Mandi Dalam, Lemari', 'status' => 'tersedia'],
            ['nama' => 'Kost Mawar Indah', 'alamat' => 'Jl. Mawar No. 7', 'kota' => 'Makassar', 'tipe' => 'Putra', 'harga_per_bulan' => 450000, 'luas_kamar' => 10, 'stok_kamar' => 3, 'fasilitas' => 'WiFi, Kipas Angin, Kamar Mandi Luar', 'status' => 'tersedia'],
            ['nama' => 'Kost Bintang', 'alamat' => 'Jl. Bintang No. 5', 'kota' => 'Gowa', 'tipe' => 'Campur', 'harga_per_bulan' => 600000, 'luas_kamar' => 15, 'stok_kamar' => 4, 'fasilitas' => 'WiFi, AC, Dapur, Kamar Mandi Dalam, Parkir', 'status' => 'tersedia'],
            ['nama' => 'Kost Anggrek', 'alamat' => 'Jl. Anggrek No. 21', 'kota' => 'Makassar', 'tipe' => 'Putri', 'harga_per_bulan' => 750000, 'luas_kamar' => 18, 'stok_kamar' => 2, 'fasilitas' => 'WiFi, AC, Kamar Mandi Dalam, TV, Lemari, Meja Belajar', 'status' => 'tersedia'],
            ['nama' => 'Kost Murah Jaya', 'alamat' => 'Jl. Jaya No. 3', 'kota' => 'Maros', 'tipe' => 'Putra', 'harga_per_bulan' => 300000, 'luas_kamar' => 9, 'stok_kamar' => 6, 'fasilitas' => 'Kipas Angin, Kamar Mandi Luar', 'status' => 'tersedia'],
            ['nama' => 'Kost Premium Sejahtera', 'alamat' => 'Jl. Sejahtera No. 88', 'kota' => 'Makassar', 'tipe' => 'Campur', 'harga_per_bulan' => 1200000, 'luas_kamar' => 25, 'stok_kamar' => 0, 'fasilitas' => 'WiFi Fiber, AC, Kamar Mandi Dalam, TV, Kulkas, Dapur, Parkir, Security 24 Jam', 'status' => 'penuh'],
        ];

        foreach ($kosts as $kost) {
            DB::table('kosts')->insert(array_merge($kost, ['created_at' => now(), 'updated_at' => now()]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kosts');
    }
};
