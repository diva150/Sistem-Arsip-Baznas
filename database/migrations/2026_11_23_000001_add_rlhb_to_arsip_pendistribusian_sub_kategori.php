<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE arsip_pendistribusian MODIFY COLUMN sub_kategori ENUM('kemanusiaan_bencana', 'paket_logistik', 'dakwah_advokasi', 'kesehatan_darurat', 'rlhb') NOT NULL");
        } elseif (Schema::hasTable('arsip_pendistribusian')) {
            Schema::table('arsip_pendistribusian', function (Blueprint $table) {
                $table->string('sub_kategori', 50)->change();
            });
        }
    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE arsip_pendistribusian MODIFY COLUMN sub_kategori ENUM('kemanusiaan_bencana', 'paket_logistik', 'dakwah_advokasi', 'kesehatan_darurat') NOT NULL");
        }
    }
};
