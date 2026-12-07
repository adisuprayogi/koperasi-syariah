<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAkunsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('akuns', function (Blueprint $table) {
            $table->id();
            $table->string('kode_akun')->unique();
            $table->string('nama_akun');
            // aset, liabilitas, ekuitas, pendapatan, beban
            $table->enum('kategori', ['aset', 'liabilitas', 'ekuitas', 'pendapatan', 'beban']);
            // Saldo normal akun: debit atau kredit
            $table->enum('tipe_normal', ['debit', 'kredit']);
            // Kode induk/grup, mis. 1100 untuk 1101 Kas
            $table->string('parent_kode')->nullable();
            // Nama grup, mis. "Aset Lancar"
            $table->string('sub_kategori')->nullable();
            // true = baris grup/header (tidak bisa dipakai transaksi)
            $table->boolean('is_induk')->default(false);
            $table->decimal('saldo_awal', 18, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('akuns');
    }
}
