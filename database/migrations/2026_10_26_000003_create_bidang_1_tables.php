<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opd', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 50)->nullable();
            $table->string('contact_person')->nullable();
            $table->string('phone', 30)->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });

        Schema::create('muzaki', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('npwz', 50)->nullable()->index();
            $table->string('nik', 30)->nullable()->index();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->foreignId('opd_id')->nullable()->constrained('opd')->onDelete('set null');
            $table->enum('type', ['individu', 'opd', 'korporasi'])->default('individu');
            $table->timestamps();
        });

        Schema::create('penerimaan_pengumpulan', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_penerimaan')->index();
            $table->string('nomor_bukti', 100)->index();
            $table->text('keterangan');
            $table->decimal('jumlah_zakat', 15, 2)->default(0);
            $table->decimal('jumlah_infak', 15, 2)->default(0);
            $table->decimal('jumlah_infak_terikat', 15, 2)->default(0);
            $table->decimal('total_penerimaan', 15, 2)->default(0);
            $table->unsignedInteger('jumlah_muzaki')->default(1);
            $table->string('file_bukti')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('penerimaan_opd', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opd_id')->constrained('opd')->onDelete('cascade');
            $table->date('tanggal_setor')->index();
            $table->unsignedTinyInteger('bulan')->index();
            $table->unsignedSmallInteger('tahun')->index();
            $table->string('nama_pegawai')->nullable();
            $table->decimal('penghasilan_kotor', 15, 2)->default(0);
            $table->decimal('potongan_zakat', 15, 2)->default(0);
            $table->decimal('potongan_infak', 15, 2)->default(0);
            $table->decimal('total_potongan', 15, 2)->default(0);
            $table->string('file_bukti')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('penerimaan_zakat_fitrah', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->index();
            $table->unsignedSmallInteger('tahun_masehi')->index();
            $table->string('tahun_hijriah', 20)->nullable();
            $table->string('nama_upz_muzaki');
            $table->string('lokasi')->nullable();
            $table->unsignedInteger('jumlah_jiwa')->default(1);
            $table->enum('bentuk_zakat', ['uang', 'beras', 'keduanya'])->default('uang');
            $table->decimal('nominal_uang', 15, 2)->default(0);
            $table->decimal('jumlah_beras_kg', 10, 2)->default(0);
            $table->string('file_bukti')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('konfirmasi_muzaki', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penerimaan_id')->nullable()->constrained('penerimaan_pengumpulan')->onDelete('set null');
            $table->foreignId('muzaki_id')->constrained('muzaki')->onDelete('cascade');
            $table->date('tanggal_konfirmasi')->index();
            $table->string('nomor_bukti', 100);
            $table->enum('media_konfirmasi', ['whatsapp', 'email', 'cetak_langsung', 'surat'])->default('whatsapp');
            $table->enum('status', ['terkirim', 'tertunda', 'gagal'])->default('terkirim');
            $table->text('catatan')->nullable();
            $table->string('file_kuitansi')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('arsip_perencanaan_bidang1', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('tahun')->index();
            $table->string('judul_dokumen');
            $table->decimal('target_pengumpulan', 15, 2)->default(0);
            $table->string('file_dokumen');
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_perencanaan_bidang1');
        Schema::dropIfExists('konfirmasi_muzaki');
        Schema::dropIfExists('penerimaan_zakat_fitrah');
        Schema::dropIfExists('penerimaan_opd');
        Schema::dropIfExists('penerimaan_pengumpulan');
        Schema::dropIfExists('muzaki');
        Schema::dropIfExists('opd');
    }
};
