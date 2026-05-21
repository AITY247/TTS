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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title'); // Untuk "Informatics Engineering Student"
            $table->text('about_text'); // Untuk paragraf "Hello! My name is..."
            $table->string('location'); // Untuk "Salatiga, Central Java"
            $table->string('email'); // Untuk email di kontak info
            $table->string('phone'); // Untuk nomor HP di kontak info
            $table->string('avatar')->nullable(); // Untuk foto profil kamu
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
