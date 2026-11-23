<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['arsip_surat_masuk', 'arsip_surat_keluar', 'arsip_disposisi', 'arsip_dokumen_administrasi'] as $tbl) {
            if (Schema::hasTable($tbl) && !Schema::hasColumn($tbl, 'link_google_drive')) {
                Schema::table($tbl, function (Blueprint $table) {
                    $table->string('link_google_drive', 1000)->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['arsip_surat_masuk', 'arsip_surat_keluar', 'arsip_disposisi', 'arsip_dokumen_administrasi'] as $tbl) {
            if (Schema::hasTable($tbl) && Schema::hasColumn($tbl, 'link_google_drive')) {
                Schema::table($tbl, function (Blueprint $table) {
                    $table->dropColumn('link_google_drive');
                });
            }
        }
    }
};
