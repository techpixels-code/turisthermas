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
        Schema::create('pacotes', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('slug')->unique();
            $table->text('descricao_curta');
            $table->text('descricao_completa');
            $table->string('endereco');
            $table->string('cidade');
            $table->string('estado');
            $table->string('duracao');
            $table->string('imagem_principal')->nullable();
            $table->json('galeria')->nullable();
            $table->text('estrutura_lazer')->nullable();
            $table->text('gastronomia')->nullable();
            $table->text('acomodacoes')->nullable();
            $table->text('horarios')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pacotes');
    }
};
