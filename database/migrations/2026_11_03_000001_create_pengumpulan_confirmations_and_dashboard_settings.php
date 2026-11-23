<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konfirmasi_pengumpulan', function (Blueprint $table) {
            $table->id();
            $table->string('source_type', 40);
            $table->unsignedBigInteger('source_id');
            $table->date('tanggal_konfirmasi');
            $table->string('narahubung')->nullable();
            $table->enum('media_konfirmasi', ['whatsapp', 'telepon', 'email', 'langsung', 'surat'])->default('whatsapp');
            $table->enum('status', ['belum_dikonfirmasi', 'dalam_proses', 'terkonfirmasi', 'perlu_perbaikan'])->default('dalam_proses');
            $table->text('hasil_konfirmasi')->nullable();
            $table->text('catatan_petugas')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['source_type', 'source_id']);
        });

        Schema::create('pengaturan_beranda', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_beranda');
        Schema::dropIfExists('konfirmasi_pengumpulan');
    }
};
