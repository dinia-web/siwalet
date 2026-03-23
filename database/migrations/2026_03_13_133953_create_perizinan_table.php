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
        Schema::create('perizinan', function (Blueprint $table) {
    $table->id('id_perizinan');

    $table->integer('nis')->nullable();
    $table->enum('jenis', ['sakit','izin']);

    $table->text('keterangan');

    $table->unsignedInteger('id_guru')->nullable();

    $table->string('file')->nullable();

    $table->timestamps();

    $table->foreign('nis')
          ->references('nis')
          ->on('siswa')
          ->nullOnDelete();

    $table->foreign('id_guru')
        ->references('id')
        ->on('guru')
          ->nullOnDelete();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perizinan');
    }
};
