<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mustahik', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_kartu', 50)->unique();
            $table->string('nik', 30)->nullable()->index();
            $table->string('no_kk', 30)->nullable()->index();
            $table->string('nama');
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->string('rt_rw', 20)->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('kota', 100)->default('Gorontalo');
            $table->string('provinsi', 100)->default('Gorontalo');
            $table->string('telepon', 30)->nullable();
            $table->enum('asnaf', ['fakir', 'miskin', 'muallaf', 'riqab', 'gharimin', 'fisabilillah', 'ibnu_sabil', 'amil'])->default('miskin')->index();
            $table->tinyInteger('desil')->nullable()->index();
            $table->enum('status_aktif', ['aktif', 'tidak_aktif'])->default('aktif')->index();
            $table->text('catatan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mustahik');
    }
};
