<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_surat_masuk', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat', 100)->index();
            $table->date('tanggal_surat')->index();
            $table->date('tanggal_diterima')->index();
            $table->string('pengirim');
            $table->text('perihal');
            $table->string('kategori_surat')->nullable()->index();
            $table->string('lokasi_fisik_berkas')->nullable(); // misal: Bantex SM-01, Lemari 2
            $table->string('file_surat')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('arsip_surat_keluar', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat', 100)->index();
            $table->date('tanggal_surat')->index();
            $table->string('tujuan');
            $table->text('perihal');
            $table->string('kategori_surat')->nullable()->index();
            $table->string('lokasi_fisik_berkas')->nullable();
            $table->string('file_surat')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('arsip_disposisi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_masuk_id')->nullable()->constrained('arsip_surat_masuk')->onDelete('set null');
            $table->string('nomor_surat_rujukan', 100)->nullable();
            $table->date('tanggal_disposisi')->index();
            $table->string('pemberi_disposisi'); // misal: Ketua, Waka 1, Waka 2, Waka 3
            $table->string('tujuan_disposisi');  // Unit/Pelaksana penerima disposisi
            $table->text('perihal')->nullable();
            $table->text('catatan_instruksi');
            $table->string('file_lembar_disposisi')->nullable(); // Scan lembar disposisi bertandatangan fisik
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('arsip_dokumen_administrasi', function (Blueprint $table) {
            $table->id();
            $table->enum('kategori_dokumen', [
                'sk',
                'sop',
                'peraturan',
                'template_surat',
                'proposal_selesai',
                'dokumen_kerjasama',
                'lainnya'
            ])->index();
            $table->string('judul_dokumen');
            $table->string('nomor_dokumen', 100)->nullable()->index();
            $table->date('tanggal_dokumen')->index();
            $table->unsignedSmallInteger('tahun')->index();
            $table->text('deskripsi')->nullable();
            $table->string('file_dokumen');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_dokumen_administrasi');
        Schema::dropIfExists('arsip_disposisi');
        Schema::dropIfExists('arsip_surat_keluar');
        Schema::dropIfExists('arsip_surat_masuk');
    }
};
