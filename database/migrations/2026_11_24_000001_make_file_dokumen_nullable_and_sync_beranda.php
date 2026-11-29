<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('arsip_dokumen_administrasi')) {
            if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
                DB::statement("ALTER TABLE arsip_dokumen_administrasi MODIFY COLUMN file_dokumen VARCHAR(255) NULL");
            } else {
                Schema::table('arsip_dokumen_administrasi', function (Blueprint $table) {
                    $table->string('file_dokumen', 255)->nullable()->change();
                });
            }
        }

        if (Schema::hasTable('pengaturan_beranda')) {
            $desk = DB::table('pengaturan_beranda')->where('key', 'deskripsi')->value('value');
            if ($desk && str_contains($desk, 'SIMBAZ')) {
                $newDesk = str_replace(
                    ['SIMBAZ (Sistem Informasi Manajemen Arsip BAZNAS Kota Gorontalo)', 'SIMBAZ'],
                    ['SIAPZ (Sistem Informasi Arsip Penerima dan Penyaluran Zakat) BAZNAS Kota Gorontalo', 'SIAPZ'],
                    $desk
                );
                DB::table('pengaturan_beranda')->where('key', 'deskripsi')->update(['value' => $newDesk]);
            }
        }

        if (Schema::hasTable('master_categories')) {
            DB::table('master_categories')
                ->where('group', 'surat_masuk')
                ->where('name', 'like', '%Permohonan Bantuan%')
                ->update(['name' => 'Permohonan Bantuan Dana']);
        }
    }

    public function down(): void
    {
        // No destructive down operation needed
    }
};
