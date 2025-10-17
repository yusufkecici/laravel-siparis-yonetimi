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
        Schema::create('order_product', function (Blueprint $table) {
            $table->id();
            // Sipariş ID'si: Hangi siparişe ait?
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            // Ürün ID'si: Hangi ürün eklendi?
            // Ürün silinirse sipariş geçmişi kaybolmasın diye 'set null' yapıyoruz.
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('set null');
            // Kaç adet sipariş edildi?
            $table->integer('quantity');
            // Bu ürün o sipariş anında hangi fiyattan satıldı?
            // Fiyatlar değişebileceği için o anki fiyatı kaydetmek ZORUNDAYIZ.
            $table->decimal('price', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_product');
    }
};
