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
        Schema::create('pessoas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->index('tenant_id');
            $table->string('nome');
            $table->integer('idade');
            $table->enum('sexo', ['m', 'f']);
            $table->string('cidade');
            $table->string('estado', 2);
            $table->enum('cor', ['branco', 'preto', 'pardo', 'amarelo', 'indigena', 'outra']);
            $table->string('cpf', 14)->unique();
            $table->string('rg', 12)->unique();
            $table->string('altura', 5);
            $table->integer('peso');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pessoas');
    }
};
