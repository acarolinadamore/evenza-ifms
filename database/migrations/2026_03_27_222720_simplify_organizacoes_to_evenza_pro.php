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
        Schema::table('organizacoes', function (Blueprint $table) {
            // Remove campos antigos
            $table->dropColumn(['plano', 'limite_eventos', 'limite_usuarios']);

            // Simplifica status para apenas ativo/inativo
            $table->dropColumn('status');
            $table->enum('status', ['ativo', 'inativo'])->default('inativo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organizacoes', function (Blueprint $table) {
            $table->enum('plano', ['basico', 'premium', 'enterprise'])->default('basico');
            $table->integer('limite_eventos')->default(10);
            $table->integer('limite_usuarios')->default(5);
            $table->dropColumn('status');
            $table->enum('status', ['ativo', 'suspenso', 'trial'])->default('trial');
        });
    }
};
