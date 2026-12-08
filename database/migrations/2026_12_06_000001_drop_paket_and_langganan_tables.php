<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('langganan_siswa');
        Schema::dropIfExists('paket_langganan');
    }

    public function down(): void
    {
        // Tidak dikembalikan karena paket langganan telah dihapus dari ERD.
    }
};
