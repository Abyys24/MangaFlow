<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('manga_id'); // ID dari MangaDex (UUID)
            $table->string('title');    // Simpan judul agar tidak perlu fetch API terus
            $table->string('cover');    // Simpan url cover
            $table->timestamps();

            // Mencegah user mem-bookmark manga yang sama 2 kali
            $table->unique(['user_id', 'manga_id']); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookmarks');
    }
};
