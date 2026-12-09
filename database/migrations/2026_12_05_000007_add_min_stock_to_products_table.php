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
        if (! Schema::hasColumn('products', 'min_stock')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->integer('min_stock')->default(10)->after('stock_qty');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('products', 'min_stock')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->dropColumn('min_stock');
            });
        }
    }
};
