<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->string('nama_pengguna');
            $table->string('judul_pengaduan');
            $table->date('tgl_lapor'); 
            $table->enum('status_laporan', ['diterima', 'proses', 'selesai', 'ditolak'])->default('diterima');
            $table->string('lokasi');
            $table->enum('kategori', ['fasilitas_rusak', 'jalan_rusak', 'kebersihan', 'lainnya']);
            $table->text('deskripsi');
            $table->string('lampiran')->nullable();
            $table->timestamps();
            
            $table->foreign('admin_id')->references('id')->on('admins')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
