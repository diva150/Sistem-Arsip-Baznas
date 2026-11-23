<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('arsip_perencanaan_bidang1', fn (Blueprint $table) => $table->string('file_dokumen')->nullable()->change());
    }

    public function down(): void
    {
        if (DB::table('arsip_perencanaan_bidang1')->whereNull('file_dokumen')->exists()) {
            throw new RuntimeException('Rollback ditolak: arsip perencanaan tanpa berkas masih ada.');
        }
        Schema::table('arsip_perencanaan_bidang1', fn (Blueprint $table) => $table->string('file_dokumen')->nullable(false)->change());
    }
};
