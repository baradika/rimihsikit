<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Make nomorKamar nullable without requiring doctrine/dbal
        DB::statement("ALTER TABLE pasiens MODIFY COLUMN nomorKamar VARCHAR(255) NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to NOT NULL (may fail if nulls exist)
        DB::statement("ALTER TABLE pasiens MODIFY COLUMN nomorKamar VARCHAR(255) NOT NULL");
    }
};


