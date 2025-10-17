<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // Otomatik artan ID (Primary Key)
            $table->string('name'); // Ürün Adı
            $table->string('sku')->unique(); // Ürün Kodu (Benzersiz olmalı)
            $table->integer('stock')->default(0); // Ana Depodaki Stok Sayısı
            $table->decimal('unit_price', 10, 2)->nullable(); // Ürün Birim Fiyatı (Geliş Fiyatı)
            $table->decimal('selling_price', 10, 2); // Ürün Satış Fiyatı (Şubeye Satış Fiyatı)
            $table->timestamps(); // created_at ve updated_at kolonlarını otomatik ekler
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
