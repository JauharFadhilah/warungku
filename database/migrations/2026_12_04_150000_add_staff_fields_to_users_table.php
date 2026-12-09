<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('staff_code', 30)->nullable()->unique()->after('id');
            $table->string('whatsapp', 30)->nullable()->after('email');
            $table->string('branch', 120)->default('Cabang Utama - Pasar Baru')->after('role');
            $table->string('status', 20)->default('Aktif')->after('branch');
            $table->string('photo')->nullable()->after('status');
            $table->string('joined_at', 50)->nullable()->after('photo');
            $table->string('avatar_theme', 20)->default('red')->after('joined_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['staff_code']);
            $table->dropColumn([
                'staff_code',
                'whatsapp',
                'branch',
                'status',
                'photo',
                'joined_at',
                'avatar_theme',
            ]);
        });
    }
};
