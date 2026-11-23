<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('arsip_data_master', function (Blueprint $table) {
            $table->boolean('is_mustahik_source')->default(false)->after('scope');
            $table->json('kolom_mapping')->nullable()->after('is_mustahik_source');
        });
    }

    public function down(): void
    {
        Schema::table('arsip_data_master', function (Blueprint $table) {
            $table->dropColumn(['is_mustahik_source', 'kolom_mapping']);
        });
    }
};
