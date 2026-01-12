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
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('platform'); // PC, PS5, Xbox, Switch, etc.
            $table->year('release_year');
            $table->string('genre'); // Action, RPG, Strategy, etc.
            $table->string('developer')->nullable();
            $table->string('publisher')->nullable();
            $table->decimal('price', 8, 2)->nullable();
            $table->decimal('rating', 3, 2)->nullable(); // 0-10
            $table->integer('reviews_count')->default(0);
            $table->string('image_url')->nullable();
            $table->text('cover_image_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
