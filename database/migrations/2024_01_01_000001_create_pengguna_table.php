<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('username', 50)->unique();
            $table->string('email', 100)->unique();
            $table->string('telepon', 20);
            $table->enum('gender', ['Laki-laki', 'Perempuan']);
            $table->string('password');
            $table->timestamps();
        });

        // Seed admin default
        DB::table('pengguna')->insert([
            'nama'       => 'Admin MBG',
            'username'   => 'admin',
            'email'      => 'admin@mbg.com',
            'telepon'    => '08123456789',
            'gender'     => 'Laki-laki',
            'password'   => Hash::make('admin123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
