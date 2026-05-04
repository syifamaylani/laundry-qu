<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransaksiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::create('transaksi', function (Blueprint $table) {
    $table->id();

    $table->foreignId('pelanggan_id')->constrained('pelanggan');
    $table->foreignId('paket_id')->constrained('paket');
    $table->foreignId('petugas_id')->constrained('petugas');
    $table->foreignId('status_id')->constrained('status');

    $table->date('tgl_masuk');
    $table->date('tgl_keluar')->nullable();

    $table->double('berat');
    $table->double('total_harga');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transaksi');
    }
}
