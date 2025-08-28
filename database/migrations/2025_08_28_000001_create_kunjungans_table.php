<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pasien_id')->nullable()->constrained('pasiens')->nullOnDelete();
            $table->text('keluhan');
            $table->dateTime('requested_date');
            $table->string('assigned_dokter_ref')->nullable();
            $table->enum('status', ['requested', 'assigned', 'cancelled', 'closed'])->default('requested');
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'requested_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungans');
    }
};


