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
        Schema::create('travel_info_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_id')->nullable()->constrained('travel_information')->onDelete('cascade'); // Foreign key to the travel_information table
            $table->string('image_path'); // Path to the image file
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_info_images');
    }
};
