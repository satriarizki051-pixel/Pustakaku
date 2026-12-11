<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sumbang_buku', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_siswa')->constrained('siswa')->onDelete('cascade');
            $table->foreignId('id_buku')->nullable()->constrained('buku')->nullOnDelete();
            $table->string('judul_buku', 200);
            $table->string('pengarang', 150)->nullable();
            $table->unsignedInteger('jumlah')->default(1);
            $table->date('tanggal_sumbang');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sumbang_buku');
    }
};
