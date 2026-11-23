<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel header/metadata setiap arsip data master yang diimpor
        Schema::create('arsip_data_master', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tabel');              // Nama tabel/identitas arsip (IZN, KDZ, dsb.)
            $table->string('deskripsi')->nullable();   // Keterangan singkat
            $table->json('kolom');                     // Array nama kolom sesuai file Excel
            $table->string('bidang', 1)->default('2'); // Hak akses bidang
            $table->string('scope')->default('distribusi_dayaguna'); // Scope role
            $table->integer('jumlah_baris')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // Tabel isi baris data setiap arsip (fleksibel via JSON)
        Schema::create('arsip_data_master_baris', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arsip_id')->constrained('arsip_data_master')->onDelete('cascade');
            $table->json('data');  // Baris data sebagai key-value JSON
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_data_master_baris');
        Schema::dropIfExists('arsip_data_master');
    }
};
