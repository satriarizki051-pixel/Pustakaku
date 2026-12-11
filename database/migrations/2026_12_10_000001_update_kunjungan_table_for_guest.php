<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kunjungan', function (Blueprint $table) {
            $table->foreignId('id_siswa')->nullable()->change();
            $table->string('nama_pengunjung', 120)->nullable()->after('id_siswa');
            $table->string('kelas_atau_instansi', 80)->nullable()->after('nama_pengunjung');
        });
    }

    public function down(): void
    {
        Schema::table('kunjungan', function (Blueprint $table) {
            $table->dropColumn(['nama_pengunjung', 'kelas_atau_instansi']);
            $table->foreignId('id_siswa')->nullable(false)->change();
        });
    }
};
