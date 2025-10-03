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
        Schema::create('categories', function (Blueprint $table) {
            $table->unsignedBigInteger("id")->autoIncrement();
            $table->string('libelle')->unique();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('statut_id')->default(1);
            $table->foreign('statut_id')->references('id')->on('statuts');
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
        Schema::dropIfExists('categories');
    }
};
