<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kosts', function (Blueprint $table) {
            $table->foreignId('pemilik_id')->nullable()->after('id')
                ->constrained('pengguna')->onDelete('cascade');
        });

        // Set kost yang sudah ada (seed data) jadi milik admin sementara
        $admin = DB::table('pengguna')->where('role', 'admin')->first();
        if ($admin) {
            DB::table('kosts')->update(['pemilik_id' => $admin->id]);
        }
    }

    public function down(): void
    {
        Schema::table('kosts', function (Blueprint $table) {
            $table->dropForeign(['pemilik_id']);
            $table->dropColumn('pemilik_id');
        });
    }
};
