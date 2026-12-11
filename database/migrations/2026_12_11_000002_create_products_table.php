<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // haremsstore.com (WooCommerce) ürünlerinin vitrin kopyası. Fiyat tutulmaz.
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('woo_id')->unique();
            $table->string('slug');
            $table->json('name');                    // tr her eşitlemede mağazadan gelir; diğer diller panelden
            $table->json('short_description')->nullable();
            $table->string('permalink', 500);
            $table->string('image', 500)->nullable(); // mağazadaki görselin adresi
            $table->json('categories')->nullable();   // [{slug, name}]
            $table->string('category_slugs', 500)->default(''); // ",sabun,cilt-bakim," biçiminde, filtre için
            $table->boolean('in_stock')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_hidden')->default(false);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
            $table->index(['is_hidden', 'is_featured']);
        });

        Schema::table('product_groups', function (Blueprint $table) {
            // Koleksiyonun eşleştiği WooCommerce kategori kısa adları, virgülle.
            $table->string('woo_category')->nullable()->after('slug');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::table('product_groups', fn (Blueprint $t) => $t->dropColumn('woo_category'));
    }
};
