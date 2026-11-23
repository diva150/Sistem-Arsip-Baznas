<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE arsip_pendistribusian MODIFY COLUMN sub_kategori ENUM('kemanusiaan_bencana', 'paket_logistik', 'dakwah_advokasi', 'kesehatan_darurat', 'rlhb') NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE arsip_pendistribusian MODIFY COLUMN sub_kategori ENUM('kemanusiaan_bencana', 'paket_logistik', 'dakwah_advokasi', 'kesehatan_darurat') NOT NULL");
    }
};
