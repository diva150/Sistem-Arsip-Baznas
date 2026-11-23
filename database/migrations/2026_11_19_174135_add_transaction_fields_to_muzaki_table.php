<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('muzaki', function (Blueprint $table) {
            $table->string('kegiatan_rkat')->nullable()->after('type'); // zakat_fitrah, maal_perorangan, maal_badan_usaha
            $table->string('via')->nullable()->after('kegiatan_rkat'); // tunai, bank_bsi, bank_btn, bank_muamalat, etc.
            $table->decimal('nominal_terakhir', 15, 2)->default(0)->after('via');
            $table->string('sumber_data')->default('manual')->after('nominal_terakhir'); // manual, zakat_fitrah, opd, zis_bulanan
            $table->text('keterangan')->nullable()->after('sumber_data');
        });
    }

    public function down(): void
    {
        Schema::table('muzaki', function (Blueprint $table) {
            $table->dropColumn(['kegiatan_rkat', 'via', 'nominal_terakhir', 'sumber_data', 'keterangan']);
        });
    }
};
