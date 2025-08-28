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
        Schema::create('pasiens', function (Blueprint $table) {
            $table->id();
            $table->string('NomorRekamMedis')->unique();
            $table->string('namaPasien');
            $table->date('tanggalLahir');
            $table->enum('jenisKelamin', ['L', 'P']);
            $table->string('alamatPasien');
            $table->string('kotaPasien');
            $table->unsignedTinyInteger('usiaPasien');
            $table->string('penyakitPasien');
            $table->char('idDokter');
            $table->date('tanggalMasuk');
            $table->date('tanggalKeluar')->nullable();
            $table->string('nomorKamar')->nullable();
            $table->timestamps();

            $table->index('penyakitPasien');
            $table->index('idDokter');
            $table->index('nomorKamar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasiens');
    }
};
