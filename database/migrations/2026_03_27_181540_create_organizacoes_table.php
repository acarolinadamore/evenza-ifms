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
        Schema::create('organizacoes', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->enum('tipo', ['empresa', 'instituicao_ensino', 'ong', 'governo', 'outros'])->default('outros');
            $table->string('documento')->nullable();
            $table->enum('plano', ['basico', 'premium', 'enterprise'])->default('basico');
            $table->enum('status', ['ativo', 'suspenso', 'trial'])->default('trial');
            $table->date('data_contratacao')->nullable();
            $table->date('data_vencimento')->nullable();
            $table->integer('limite_eventos')->default(10);
            $table->integer('limite_usuarios')->default(5);
            $table->string('contato_responsavel')->nullable();
            $table->string('email_responsavel')->nullable();
            $table->string('telefone')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizacoes');
    }
};
