<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tornar a coluna sexo nullable
        DB::statement('ALTER TABLE participantes ALTER COLUMN sexo DROP NOT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverter: tornar a coluna NOT NULL novamente
        DB::statement('ALTER TABLE participantes ALTER COLUMN sexo SET NOT NULL');
    }
};
