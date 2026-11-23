<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penerimaan_zakat_fitrah', function (Blueprint $table) {
            $table->enum('jenis_sumber', ['perorangan', 'kelurahan', 'opd'])
                  ->default('perorangan')
                  ->after('nama_upz_muzaki');
        });
    }

    public function down(): void
    {
        Schema::table('penerimaan_zakat_fitrah', function (Blueprint $table) {
            $table->dropColumn('jenis_sumber');
        });
    }
};
