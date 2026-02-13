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
        Schema::create('aspirasi', function (Blueprint $table) {
            $table->id('id_aspirasi');
            $table->unsignedBigInteger('id_kategori');
            $table->foreign('id_kategori')
                  ->references('id_kategori')
                  ->on('kategori')
                  ->onDelete('cascade');

            $table->unsignedBigInteger('id_user');
             $table->foreign('id_user')
                  ->references('id_user')
                  ->on('users')
                  ->onDelete('cascade');

            $table->unsignedBigInteger('id_input_aspirasi');
            $table->foreign('id_input_aspirasi')
                  ->references('id_input_aspirasi')
                  ->on('input_aspirasi')
                  ->onDelete('cascade');
            $table->enum('status',['menunggu','diproses','selesai']);
            $table->boolean('setuju')->default(false);
            $table->date('tgl_aspirasi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirasi');
    }
};
