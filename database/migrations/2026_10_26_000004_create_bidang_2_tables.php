<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_pendistribusian', function (Blueprint $table) {
            $table->id();
            $table->enum('sub_kategori', ['kemanusiaan_bencana', 'paket_logistik', 'dakwah_advokasi', 'kesehatan_darurat'])->index();
            $table->enum('program_rkat', ['kemanusiaan', 'pendidikan', 'kesehatan', 'ekonomi', 'dakwah_advokasi'])->default('kemanusiaan')->index();
            $table->string('nomor_arsip', 100)->unique();
            $table->string('nama_kegiatan');
            $table->date('tanggal_kegiatan')->index();
            $table->date('tanggal_penyaluran')->index();
            $table->date('tanggal_laporan_kejadian')->nullable();
            
            // Khusus bencana
            $table->foreignId('jenis_bencana_id')->nullable()->constrained('master_categories')->onDelete('set null');
            $table->text('deskripsi_kejadian')->nullable();

            // Asnaf BAZNAS
            $table->enum('asnaf', ['fakir', 'miskin', 'muallaf', 'riqab', 'gharimin', 'fisabilillah', 'ibnu_sabil', 'amil'])->default('miskin')->index();
            
            // Penerima & Anggaran
            $table->string('nama_penerima_kelompok');
            $table->unsignedInteger('jumlah_kk_jiwa')->default(1);
            $table->string('lokasi_kegiatan')->nullable();
            $table->text('alamat')->nullable();
            $table->decimal('anggaran_satuan', 15, 2)->default(0);
            $table->unsignedInteger('jumlah_paket_kk')->default(1);
            $table->decimal('total_anggaran', 15, 2)->default(0);
            $table->enum('sumber_dana', ['baznas', 'luar_baznas', 'kemitraan'])->default('baznas');

            // Dokumen
            $table->string('file_bast')->nullable();
            $table->string('file_lpj')->nullable();
            $table->text('keterangan')->nullable();
            
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('arsip_pendayagunaan', function (Blueprint $table) {
            $table->id();
            $table->enum('sub_kategori', ['ekonomi', 'kesehatan_preventif', 'pendidikan'])->index();
            $table->enum('program_rkat', ['kemanusiaan', 'pendidikan', 'kesehatan', 'ekonomi', 'dakwah_advokasi'])->default('ekonomi')->index();
            $table->foreignId('jenis_program_id')->nullable()->constrained('master_categories')->onDelete('set null');
            $table->string('nomor_arsip', 100)->unique();
            $table->string('nama_program');
            
            // Profil Mustahik / Penerima
            $table->string('nama_mustahik_lembaga');
            $table->string('nik', 30)->nullable()->index();
            $table->string('telepon', 30)->nullable();
            $table->text('alamat')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('jenis_bantuan'); // Modal Usaha, Alat Usaha, Beasiswa, Bantuan Faskes, dll.
            
            // Tanggal
            $table->date('tanggal_kegiatan')->index();
            $table->date('tanggal_laporan_masuk')->nullable();
            $table->date('tanggal_penyerahan')->index();

            // Asnaf & Anggaran
            $table->enum('asnaf', ['fakir', 'miskin', 'muallaf', 'riqab', 'gharimin', 'fisabilillah', 'ibnu_sabil', 'amil'])->default('miskin')->index();
            $table->decimal('nominal_bantuan', 15, 2)->default(0);
            $table->unsignedInteger('jumlah_penerima')->default(1);

            // Dokumen & Foto
            $table->text('catatan')->nullable();
            $table->string('file_dokumen')->nullable();
            $table->string('file_foto_usaha')->nullable(); // Foto usaha, ternak, logo
            
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_pendayagunaan');
        Schema::dropIfExists('arsip_pendistribusian');
    }
};
