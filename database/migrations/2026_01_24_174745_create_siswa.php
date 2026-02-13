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
                Schema::create('siswa', function (Blueprint $table) {
                $table->char('nisn', 10)->primary();                         // PRIMARY KEY (auto increment)
                $table->string('nama', 50);
                $table->integer('kelas');             // 10, 11, 12
                $table->string('jurusan', 50);
                $table->timestamps();
            });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
