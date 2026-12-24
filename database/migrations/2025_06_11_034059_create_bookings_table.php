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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade'); // ID of the user who made the booking
            $table->foreignId('tour_id')->nullable()->constrained('tours')->onDelete('cascade'); // Foreign key to the tours table
            $table->date('booking_date');
            $table->integer('number_of_people');  
            $table->decimal('total_price', 8, 2); 
            $table->string('status');             
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
