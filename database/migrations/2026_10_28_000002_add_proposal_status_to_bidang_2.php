<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        foreach (['arsip_pendistribusian' => 'tanggal_penyaluran', 'arsip_pendayagunaan' => 'tanggal_penyerahan'] as $table => $date) {
            Schema::table($table, function (Blueprint $blueprint) use ($date) {
                $blueprint->date($date)->nullable()->change();
                $blueprint->string('status_proposal', 20)->default('selesai')->index();
            });
        }
    }

    public function down(): void
    {
        foreach (['arsip_pendistribusian' => 'tanggal_penyaluran', 'arsip_pendayagunaan' => 'tanggal_penyerahan'] as $table => $date) {
            if (DB::table($table)->where('status_proposal', '!=', 'selesai')->orWhereNull($date)->exists()) {
                throw new RuntimeException('Rollback ditolak: masih ada proposal yang belum selesai.');
            }
        }
        foreach (['arsip_pendistribusian' => 'tanggal_penyaluran', 'arsip_pendayagunaan' => 'tanggal_penyerahan'] as $table => $date) {
            Schema::table($table, function (Blueprint $blueprint) use ($date) {
                $blueprint->dropColumn('status_proposal');
                $blueprint->date($date)->nullable(false)->change();
            });
        }
    }
};
