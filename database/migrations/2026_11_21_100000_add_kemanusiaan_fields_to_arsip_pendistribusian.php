<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('arsip_pendistribusian', function (Blueprint $table) {
            $table->string('nama_bencana', 150)->nullable()->after('jenis_bencana_id');
            $table->string('program_manual', 255)->nullable()->after('nama_bencana');
            $table->string('asal_proposal', 255)->nullable()->after('program_manual');
        });
    }

    public function down(): void
    {
        Schema::table('arsip_pendistribusian', function (Blueprint $table) {
            $table->dropColumn(['nama_bencana', 'program_manual', 'asal_proposal']);
        });
    }
};
