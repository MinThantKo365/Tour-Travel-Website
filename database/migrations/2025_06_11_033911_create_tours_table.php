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
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guide_id')->nullable()->constrained('users')->onDelete('cascade'); // Tour Guide ID
            $table->foreignId('driver_id')->nullable()->constrained('users')->onDelete('cascade'); // Tour Guide ID
            $table->foreignId('hotel_id')->nullable()->constrained('hotels')->onDelete('cascade'); // Hotel  ID
            $table->string('title');     // Name of the tour
            $table->text('description'); // Description of the tour
            $table->string('cover_img');
            $table->string('duration');     // Duration of the tour
            $table->decimal('price', 8, 2); // Price of the tour
            $table->dateTime('start_time'); // Start time of the tour
            $table->dateTime('end_time');   // End time of the tour
            $table->integer('available_seats');
            $table->string('type_of_tour'); // Type of tour (e.g., Group, Family, Private)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
