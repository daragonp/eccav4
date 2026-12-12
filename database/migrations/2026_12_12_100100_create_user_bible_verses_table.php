<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_bible_verses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('book', 64);
            $table->unsignedSmallInteger('chapter');
            $table->unsignedSmallInteger('verse');
            $table->string('pretty_ref', 120);
            $table->text('verse_text')->nullable();
            $table->string('color', 20)->nullable();
            $table->boolean('is_favorite')->default(false);
            $table->text('note')->nullable();
            $table->json('study_dates')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'book', 'chapter', 'verse'], 'user_bible_verses_unique_ref');
            $table->index(['user_id', 'is_favorite']);
            $table->index(['user_id', 'color']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_bible_verses');
    }
};
