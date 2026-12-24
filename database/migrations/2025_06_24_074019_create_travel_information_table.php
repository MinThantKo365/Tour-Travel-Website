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
        Schema::create('travel_information', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Title of the travel information
            $table->longText('description');
            $table->string('location');// Detailed description of the travel information
            $table->decimal('latitude', 10, 8); // Latitude for the location
            $table->decimal('longitude', 11, 8); // Longitude for the location
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_information');
    }
};
