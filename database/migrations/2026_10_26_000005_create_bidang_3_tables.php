<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rkat_targets', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('tahun')->unique();
            $table->decimal('target_zakat_maal', 15, 2)->default(0);
            $table->decimal('target_infak_sedekah', 15, 2)->default(0);
            $table->decimal('target_infak_terikat', 15, 2)->default(0);
            $table->decimal('target_zakat_fitrah', 15, 2)->default(0);
            
            // Target Penyaluran 5 Program
            $table->decimal('target_kemanusiaan', 15, 2)->default(0);
            $table->decimal('target_pendidikan', 15, 2)->default(0);
            $table->decimal('target_kesehatan', 15, 2)->default(0);
            $table->decimal('target_ekonomi', 15, 2)->default(0);
            $table->decimal('target_dakwah', 15, 2)->default(0);
            
            // Hak Amil
            $table->decimal('target_amil', 15, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('master_akun_amil', function (Blueprint $table) {
            $table->id();
            $table->string('kode_akun', 50)->unique();
            $table->string('nama_akun'); // Bank Muamalat-Amil, Bank BTN-Amil, Kas Tunai Amil
            $table->string('nomor_rekening', 50)->nullable();
            $table->decimal('saldo_awal', 15, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('transaksi_amil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('master_akun_amil_id')->constrained('master_akun_amil')->onDelete('cascade');
            $table->date('tanggal')->index();
            $table->enum('jenis_transaksi', ['debit', 'kredit'])->index();
            $table->decimal('nominal', 15, 2)->default(0);
            $table->text('deskripsi');
            $table->string('kode_rkat', 50)->nullable();
            $table->string('file_bukti')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('laporan_keuangan_arsip', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('periode_bulan')->nullable()->index();
            $table->unsignedSmallInteger('periode_tahun')->index();
            $table->enum('jenis_laporan', [
                'realisasi_rkat_b1',
                'realisasi_asnaf_b2',
                'realisasi_program_b2',
                'infak_terikat',
                'rekap_amil',
                'komprehensif'
            ])->index();
            $table->string('judul_laporan');
            $table->string('file_pdf')->nullable();
            $table->string('file_excel')->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('generated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_keuangan_arsip');
        Schema::dropIfExists('transaksi_amil');
        Schema::dropIfExists('master_akun_amil');
        Schema::dropIfExists('rkat_targets');
    }
};
