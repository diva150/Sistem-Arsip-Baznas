<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_lampiran_files', function (Blueprint $table) {
            $table->id();
            $table->string('parent_type', 50)->index(); // 'pendistribusian', 'pendayagunaan', 'penerimaan', 'opd', 'fitrah', 'administrasi', 'surat_masuk', 'surat_keluar'
            $table->unsignedBigInteger('parent_id')->index();
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_title')->nullable();
            $table->unsignedBigInteger('file_size')->default(0); // in bytes
            $table->string('mime_type', 100)->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_lampiran_files');
    }
};
