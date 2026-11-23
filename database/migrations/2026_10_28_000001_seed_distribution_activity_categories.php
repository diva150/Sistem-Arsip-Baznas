<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('arsip_pendistribusian')->select('nama_kegiatan')->distinct()->pluck('nama_kegiatan') as $name) {
            if (!DB::table('master_categories')->where('bidang', '2')->where('group', 'kegiatan_pendistribusian')->where('name', $name)->exists()) {
                DB::table('master_categories')->insert([
                    'bidang' => '2',
                    'group' => 'kegiatan_pendistribusian',
                    'name' => $name,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Catalog entries may have been edited or used since migration; retain them.
    }
};
