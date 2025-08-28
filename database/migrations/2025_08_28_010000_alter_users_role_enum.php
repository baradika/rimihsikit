<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update enum to include operator and dokter
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin','operator','dokter','user') NOT NULL DEFAULT 'user'");
    }

    public function down(): void
    {
        // Revert to original enum
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin','user') NOT NULL DEFAULT 'user'");
    }
};


