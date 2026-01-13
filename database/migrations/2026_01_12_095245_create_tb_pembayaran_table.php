<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pembayaran', function (Blueprint $table) {
            $table->bigIncrements('pembayaran_id');
            $table->date('pembayaran_tanggal');
            $table->unsignedBigInteger('warga_id');
            $table->unsignedBigInteger('jenis_iuran_id');
            $table->string('pembayaran_periode', 50);
            $table->decimal('pembayaran_nominal', 10, 2);
            $table->enum('pembayaran_status', ['Lunas', 'Belum Lunas'])->default('Lunas');
            $table->text('pembayaran_keterangan')->nullable();
            $table->timestamps();

            $table->foreign('warga_id')->references('warga_id')->on('tb_warga')->onDelete('cascade');
            $table->foreign('jenis_iuran_id')->references('jenis_iuran_id')->on('tb_jenis_iuran')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pembayaran');
    }
};