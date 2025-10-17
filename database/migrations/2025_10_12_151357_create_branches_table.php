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
        Schema::create('branches', function (Blueprint $table) {
            $table->id(); // Otomatik artan ID (Primary Key)
            $table->string('name'); // Şube Adı
            $table->string('contact_person'); // Şube Yetkilisi Adı
            $table->text('address')->nullable(); // Şube Adresi
            $table->string('phone')->nullable(); // Şube Yetkilisi Telefonu
            $table->string('email')->unique(); // Şube Yetkilisi E-postası (Benzersiz olmalı)
            $table->timestamps(); // created_at ve updated_at kolonlarını otomatik ekler
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
