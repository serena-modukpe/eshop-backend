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
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->unsignedBigInteger("id")->autoIncrement();
            $table->string('ref',10)->unique();
            $table->string('nom');
            $table->string('prenoms');
            $table->string('ville')->nullable();
            $table->string('email')->unique();
            $table->unsignedBigInteger('statut_id')->default(1);
            $table->foreign('statut_id')->references('id')->on('statuts');
            $table->string('telephone')->nullable();
            $table->string('password');
            $table->string('first_connexion')->nullable();
            $table->string('last_connexion')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->boolean('verify')->default(0);
            $table->string('code_email')->nullable();
            $table->dateTime('last_activity')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};
