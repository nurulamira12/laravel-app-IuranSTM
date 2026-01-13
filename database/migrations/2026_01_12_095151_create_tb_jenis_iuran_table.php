<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_jenis_iuran', function (Blueprint $table) {
            $table->bigIncrements('jenis_iuran_id');
            $table->string('jenis_iuran_nama', 100);
            $table->decimal('jenis_iuran_nominal', 10, 2);
            $table->text('jenis_iuran_deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_jenis_iuran');
    }
};