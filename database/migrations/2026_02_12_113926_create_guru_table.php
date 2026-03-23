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
    Schema::create('guru', function (Blueprint $table) {
        $table->increments('id');

        // IDENTITAS
        $table->string('nama');
        $table->string('nip')->nullable()->unique();

        // MULTI ROLE
        $table->json('roles'); // ["pengajar","walikelas"]

        // RELASI KE USER (opsional login)
        $table->unsignedInteger('user_id')->nullable();


        $table->timestamps();
        $table->foreign('user_id')
            ->references('id_user')
            ->on('users')
            ->onDelete('set null');
            });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guru');
    }
};
