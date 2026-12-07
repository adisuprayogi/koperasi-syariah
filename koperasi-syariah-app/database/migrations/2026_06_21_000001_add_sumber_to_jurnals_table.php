<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom pelacak sumber transaksi untuk jurnal hasil posting otomatis.
     */
    public function up(): void
    {
        Schema::table('jurnals', function (Blueprint $table) {
            // Jenis sumber: simpanan, pembiayaan_cair, angsuran. NULL = jurnal manual.
            $table->string('sumber_tipe')->nullable()->after('pengurus_id');
            // ID baris sumber (transaksi simpanan / pengajuan / transaksi angsuran).
            $table->unsignedBigInteger('sumber_id')->nullable()->after('sumber_tipe');

            $table->index(['sumber_tipe', 'sumber_id']);
        });
    }

    public function down(): void
    {
        Schema::table('jurnals', function (Blueprint $table) {
            $table->dropIndex(['sumber_tipe', 'sumber_id']);
            $table->dropColumn(['sumber_tipe', 'sumber_id']);
        });
    }
};
