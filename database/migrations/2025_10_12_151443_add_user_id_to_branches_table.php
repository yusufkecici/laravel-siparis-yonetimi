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
        Schema::table('branches', function (Blueprint $table) {
            // 'email' kolonundan sonra 'user_id' kolonunu ekliyoruz.
            // Bu kolon, şubenin yönetici kullanıcısını belirtir.
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null')->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            //
        });
    }
};
