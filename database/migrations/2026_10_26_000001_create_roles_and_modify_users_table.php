<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('display_name');
            $table->string('bidang')->nullable(); // 'all', '1', '2', '3', '4'
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('id')->constrained('roles')->onDelete('set null');
            $table->string('username')->nullable()->unique()->after('name');
            $table->string('nip', 50)->nullable()->after('username');
            $table->string('phone', 30)->nullable()->after('nip');
            $table->string('avatar')->nullable()->after('phone');
            $table->boolean('is_active')->default(true)->after('password');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn(['role_id', 'username', 'nip', 'phone', 'avatar', 'is_active', 'last_login_at']);
        });

        Schema::dropIfExists('roles');
    }
};
