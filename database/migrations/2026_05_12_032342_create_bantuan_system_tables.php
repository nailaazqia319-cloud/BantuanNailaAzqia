<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run migrations
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | USER
        |--------------------------------------------------------------------------
        */
        Schema::create('user', function (Blueprint $table) {
            $table->id();

            $table->string('username')->unique();
            $table->string('password');

            $table->enum('role', [
                'admin',
                'petugas',
                'penerima'
            ])->default('penerima');

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | PENERIMA
        |--------------------------------------------------------------------------
        */
        Schema::create('penerima', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id')->nullable();

            $table->string('nik')->unique();
            $table->string('nama');
            $table->text('alamat');
            $table->string('telepon')->nullable();

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('user')
                ->onDelete('set null');
        });

        /*
        |--------------------------------------------------------------------------
        | KATEGORI_BANTUAN
        |--------------------------------------------------------------------------
        */
        Schema::create('kategori_bantuan', function (Blueprint $table) {
            $table->id();

            $table->string('nama_kategori');

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | JENIS_BANTUAN
        |--------------------------------------------------------------------------
        */
        Schema::create('jenis_bantuan', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('kategori_bantuan_id');

            $table->string('nama_bantuan');
            $table->text('deskripsi')->nullable();
            $table->decimal('nominal', 15, 2);

            $table->timestamps();

            $table->foreign('kategori_bantuan_id')
                ->references('id')
                ->on('kategori_bantuan')
                ->onDelete('cascade');
        });

        /*
        |--------------------------------------------------------------------------
        | STATUS_PENGAJUAN
        |--------------------------------------------------------------------------
        */
        Schema::create('status_pengajuan', function (Blueprint $table) {
            $table->id();

            $table->string('nama_status');

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | PENGAJUAN
        |--------------------------------------------------------------------------
        */
        Schema::create('pengajuan', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('penerima_id');
            $table->unsignedBigInteger('jenis_bantuan_id');
            $table->unsignedBigInteger('status_pengajuan_id');

            $table->date('tanggal_pengajuan');

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->foreign('penerima_id')
                ->references('id')
                ->on('penerima')
                ->onDelete('cascade');

            $table->foreign('jenis_bantuan_id')
                ->references('id')
                ->on('jenis_bantuan')
                ->onDelete('cascade');

            $table->foreign('status_pengajuan_id')
                ->references('id')
                ->on('status_pengajuan')
                ->onDelete('cascade');
        });

        /*
        |--------------------------------------------------------------------------
        | PENYALURAN
        |--------------------------------------------------------------------------
        */
        Schema::create('penyaluran', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('pengajuan_id');

            $table->date('tanggal_penyaluran');

            $table->decimal('jumlah', 15, 2);

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->foreign('pengajuan_id')
                ->references('id')
                ->on('pengajuan')
                ->onDelete('cascade');
        });

        /*
        |--------------------------------------------------------------------------
        | BERITA
        |--------------------------------------------------------------------------
        */
        Schema::create('berita', function (Blueprint $table) {
            $table->id();

            $table->string('judul');

            $table->text('isi');

            $table->string('gambar')->nullable();

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | KOMENTAR
        |--------------------------------------------------------------------------
        */
        Schema::create('komentar', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('berita_id');

            $table->string('nama');

            $table->text('komentar');

            $table->timestamps();

            $table->foreign('berita_id')
                ->references('id')
                ->on('berita')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse migrations
     */
    public function down(): void
    {
        Schema::dropIfExists('komentar');
        Schema::dropIfExists('berita');
        Schema::dropIfExists('penyaluran');
        Schema::dropIfExists('pengajuan');
        Schema::dropIfExists('status_pengajuan');
        Schema::dropIfExists('jenis_bantuan');
        Schema::dropIfExists('kategori_bantuan');
        Schema::dropIfExists('penerima');
        Schema::dropIfExists('user');
    }
};