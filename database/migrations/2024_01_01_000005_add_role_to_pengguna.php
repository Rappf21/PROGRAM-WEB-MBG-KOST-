<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->enum('role', ['admin', 'pemilik', 'pengguna'])->default('pengguna')->after('password');
        });

        // Set akun admin yang sudah ada menjadi role admin
        DB::table('pengguna')->where('username', 'admin')->update(['role' => 'admin']);
    }

    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
