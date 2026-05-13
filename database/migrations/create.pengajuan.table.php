<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // 1. Kategori Bantuan
        Schema::create('kategori_bantuan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori');
            $table->timestamps();
        });

        // 2. Jenis Bantuan
        Schema::create('jenis_bantuan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kategori_bantuan_id');
            $table->string('nama_bantuan');
            $table->text('deskripsi')->nullable();
            $table->decimal('nominal', 15, 2);
            $table->timestamps();
            $table->foreign('kategori_bantuan_id')->references('id')->on('kategori_bantuan')->onDelete('cascade');
        });

        // 3. Status Pengajuan
        Schema::create('status_pengajuan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_status');
            $table->timestamps();
        });

        // 4. Pengajuan
        Schema::create('pengajuan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('penerima_id');
            $table->unsignedBigInteger('jenis_bantuan_id');
            $table->unsignedBigInteger('status_pengajuan_id');
            $table->date('tanggal_pengajuan');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('penerima_id')->references('id')->on('penerima')->onDelete('cascade');
            $table->foreign('jenis_bantuan_id')->references('id')->on('jenis_bantuan')->onDelete('cascade');
            $table->foreign('status_pengajuan_id')->references('id')->on('status_pengajuan')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('pengajuan');
        Schema::dropIfExists('status_pengajuan');
        Schema::dropIfExists('jenis_bantuan');
        Schema::dropIfExists('kategori_bantuan');
    }
};