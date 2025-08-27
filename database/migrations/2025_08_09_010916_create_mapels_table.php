<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/..._create_users_table.php
    // database/migrations/..._create_mapels_table.php
public function up()
{
    Schema::create('mapel', function (Blueprint $table) {
        $table->id(); // Sesuai dengan id_mapel
        $table->string('nama_mapel');
        // Relasi ke guru (user dengan role 'guru')
        $table->foreignId('guru_id')->constrained('users')->onDelete('cascade');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mapels');
    }
};
