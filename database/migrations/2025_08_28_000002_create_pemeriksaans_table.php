<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            $table->string('dokter_ref');
            $table->boolean('perlu_dirawat')->default(false);
            $table->string('ruangan_kode')->nullable();
            $table->string('diagnosis');
            $table->text('obat')->nullable();
            $table->string('dosis')->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->date('tanggal_keluar')->nullable();
            $table->enum('status_pemulihan', ['belum_sembuh', 'sembuh'])->default('belum_sembuh');
            $table->timestamps();
            $table->index(['dokter_ref', 'ruangan_kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};


