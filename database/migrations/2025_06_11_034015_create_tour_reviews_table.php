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
        Schema::create('tour_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->nullable()->constrained('tours')->onDelete('cascade'); // Foreign key to the tours table
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade'); // ID of the user who wrote the review
            $table->integer('rating'); // Rating given by the user (1-5)
            $table->longText('review_message'); // Text of the review
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_reviews');
    }
};
