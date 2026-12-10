<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Foto kartu di halaman Profil Dewan (rasio 4:5) dipisah dari foto
     * detail profil (potret 4:5 berbeda) agar keduanya bisa diatur sendiri.
     */
    public function up(): void
    {
        Schema::table('profil_dewans', function (Blueprint $table) {
            $table->string('foto_path')->nullable()->after('nama_lengkap');
            $table->string('foto_detail_path')->nullable()->after('foto_path');
        });
    }

    public function down(): void
    {
        Schema::table('profil_dewans', function (Blueprint $table) {
            $table->dropColumn(['foto_path', 'foto_detail_path']);
        });
    }
};
