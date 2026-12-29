<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // WooCommerce Store API kuruş/cent cinsinden fiyat. Yoksa boş kalır, uydurulmaz.
            $table->unsignedInteger('price')->nullable()->after('image');
            $table->unsignedInteger('regular_price')->nullable()->after('price');
            $table->unsignedInteger('price_min')->nullable()->after('regular_price');
            $table->unsignedInteger('price_max')->nullable()->after('price_min');
            $table->string('currency_code', 8)->nullable()->after('price_max');
            $table->unsignedTinyInteger('currency_minor_unit')->nullable()->after('currency_code');
            $table->string('currency_prefix', 16)->nullable()->after('currency_minor_unit');
            $table->string('currency_suffix', 16)->nullable()->after('currency_prefix');
            $table->boolean('on_sale')->default(false)->after('currency_suffix');
        });

        Schema::create('store_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('woo_id')->unique();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('permalink', 500);
            $table->unsignedBigInteger('parent_woo_id')->default(0);
            $table->unsignedInteger('product_count')->default(0);
            $table->string('image', 500)->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
            $table->index(['parent_woo_id', 'sort']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_categories');
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'price', 'regular_price', 'price_min', 'price_max',
                'currency_code', 'currency_minor_unit', 'currency_prefix', 'currency_suffix', 'on_sale',
            ]);
        });
    }
};
