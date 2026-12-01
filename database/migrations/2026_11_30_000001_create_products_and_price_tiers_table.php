<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('barcode')->index();
            $table->string('name');
            $table->string('category_slug')->index();
            $table->string('category_name');
            $table->string('thumbnail_url')->nullable();
            $table->integer('stock_pcs')->default(0);
            $table->string('stock_pack_label')->default('0 Dus');
            $table->unsignedBigInteger('cost_price')->default(0); // HPP
            $table->unsignedBigInteger('retail_price');
            $table->string('unit', 20)->default('pcs');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('product_price_tiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('min_qty');
            $table->string('tier_note')->nullable(); // misal: "1 Dus (12 pcs)"
            $table->unsignedBigInteger('wholesale_price');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_price_tiers');
        Schema::dropIfExists('products');
    }
};