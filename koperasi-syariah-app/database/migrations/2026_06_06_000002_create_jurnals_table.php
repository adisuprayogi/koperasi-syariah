<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJurnalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jurnals', function (Blueprint $table) {
            $table->id();
            $table->string('kode_jurnal')->unique();
            $table->date('tanggal');
            $table->foreignId('akun_debit_id')->constrained('akuns');
            $table->foreignId('akun_kredit_id')->constrained('akuns');
            $table->decimal('jumlah', 18, 2);
            $table->text('keterangan')->nullable();
            $table->string('bukti')->nullable();
            $table->foreignId('pengurus_id')->nullable()->constrained('pengurus');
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
        Schema::dropIfExists('jurnals');
    }
}
