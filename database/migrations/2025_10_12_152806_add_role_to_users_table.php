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
            // 'name' kolonundan sonra 'role' kolonunu ekliyoruz.
            // admin, sube gibi rolleri tutacak. Varsayılan 'sube' olsun.
            $table->string('role')->default('sube')->after('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Bu migration geri alınırsa 'role' kolonunu kaldır.
            $table->dropColumn('role');
        });
    }
};