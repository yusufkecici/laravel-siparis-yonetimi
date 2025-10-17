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
        Schema::table('order_product', function (Blueprint $table) {
            // 'product_id' kolonundan sonra yeni kolonumuzu ekliyoruz.
            // Bu kolon, sadece şube listede olmayan bir ürün istediğinde doldurulacak,
            // bu yüzden 'nullable' (boş olabilir) olmalı.
            $table->string('custom_product_name')->nullable()->after('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_product', function (Blueprint $table) {
            // Eğer bu değişikliği geri almak istersek, bu kolonu tablodan kaldırırız.
            $table->dropColumn('custom_product_name');
        });
    }
};