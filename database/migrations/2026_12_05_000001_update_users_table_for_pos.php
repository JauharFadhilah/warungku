<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 30)->nullable()->after('email');
            }

            if (! Schema::hasColumn('users', 'branch_id')) {
                $table->unsignedBigInteger('branch_id')->nullable()->default(1)->after('role');
            }
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->enum('role', ['admin', 'kasir', 'user'])->default('kasir')->change();

            if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
                $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')->change();
            } else {
                $table->string('status', 20)->default('aktif')->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->enum('role', ['admin', 'user'])->default('user')->change();
            $table->string('status', 20)->default('Aktif')->change();

            $columnsToDrop = array_values(array_filter(
                ['phone', 'branch_id'],
                fn (string $col): bool => Schema::hasColumn('users', $col)
            ));

            if ($columnsToDrop !== []) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
