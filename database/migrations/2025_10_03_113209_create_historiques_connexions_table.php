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
        Schema::create('historiques_connexions', function (Blueprint $table) {
            $table->unsignedBigInteger("id")->autoIncrement();
            $table->string('action');
            $table->string('connexion_ip');
            $table->string('last_activity')->nullable();
            $table->string('last_connexion')->nullable();
            $table->string('connexion_location')->nullable();
            $table->string('connexion_type')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')->references('id')->on('utilisateurs');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('utilisateurs');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historiques_connexions');
    }
};
