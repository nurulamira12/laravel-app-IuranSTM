<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_warga', function (Blueprint $table) {
            $table->bigIncrements('warga_id');
            $table->string('warga_id_number', 20)->unique();
            $table->string('warga_nama', 100);
            $table->text('warga_alamat');
            $table->string('warga_telepon', 20);
            $table->enum('warga_status', ['Aktif', 'Tidak Aktif'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_warga');
    }
};