<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('action'); // 'login', 'logout', 'create', 'update', 'delete', 'download', 'print'
            $table->string('module'); // 'bidang_1', 'bidang_2', 'bidang_3', 'bidang_4', 'pengaturan', 'auth'
            $table->string('record_id')->nullable();
            $table->text('description')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('master_categories', function (Blueprint $table) {
            $table->id();
            $table->string('bidang', 20); // '1', '2', '3', '4', 'umum'
            $table->string('group', 50);  // 'jenis_bencana', 'program_ekonomi', 'program_kesehatan', 'program_pendidikan', 'jenis_bantuan', 'kategori_surat', 'kategori_dokumen'
            $table->string('code', 50)->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_categories');
        Schema::dropIfExists('activity_logs');
    }
};
