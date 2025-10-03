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
        //
        Schema::table('refresh_tokens', function (Blueprint $table) {
            $table->string('token')->unique()->after('id');
            $table->foreignId('user_id')->constrained('utilisateurs')->onDelete('cascade');
            $table->boolean('revoked')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
