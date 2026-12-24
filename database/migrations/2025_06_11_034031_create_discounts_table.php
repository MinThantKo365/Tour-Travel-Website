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
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->nullable()->constrained('tours')->onDelete('cascade'); // Foreign key to the tours table
            $table->string('discount_code'); // Discount code
            $table->decimal('discount_price', 8, 2); // Amount of discount
            $table->date('valid_from'); // Start date of the discount
            $table->date('final_valid'); // End date of the discount
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};
