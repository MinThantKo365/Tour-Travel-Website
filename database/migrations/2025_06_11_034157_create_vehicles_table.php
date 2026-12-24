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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->nullable()->constrained('tours')->onDelete('cascade'); // Foreign key to the tours table
            $table->string('vehicle_number'); // Vehicle registration number
            $table->string('capacity'); // number of passengers the vehicle can accommodate
            $table->string('vehicle_type');  // Type of vehicle (e.g., bus, car, van)
            $table->string('vehicle_image');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
