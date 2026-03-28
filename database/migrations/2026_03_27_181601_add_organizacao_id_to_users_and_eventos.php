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
            $table->foreignId('organizacao_id')->nullable()->constrained('organizacoes')->onDelete('cascade');
        });

        Schema::table('eventos', function (Blueprint $table) {
            $table->foreignId('organizacao_id')->nullable()->constrained('organizacoes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['organizacao_id']);
            $table->dropColumn('organizacao_id');
        });

        Schema::table('eventos', function (Blueprint $table) {
            $table->dropForeign(['organizacao_id']);
            $table->dropColumn('organizacao_id');
        });
    }
};
