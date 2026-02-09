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
        Schema::create('nilais', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('mapel_id');
        $table->unsignedBigInteger('siswa_id');
        $table->unsignedBigInteger('guru_id');
        $table->integer('nilai');
        $table->timestamps();

        // foreign key (opsional tapi direkomendasikan)
        $table->foreign('mapel_id')->references('id')->on('mapels')->onDelete('cascade');
        $table->foreign('siswa_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('guru_id')->references('id')->on('users')->onDelete('cascade');
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};
