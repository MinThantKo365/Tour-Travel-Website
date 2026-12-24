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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->onDelete('cascade'); ; // ID of the user making the payment
            $table->decimal('amount', 10, 2); // Amount paid
            $table->string('payment_method'); // Method of payment (e.g., credit card, PayPal)
            $table->string('transaction_id')->unique(); // Unique transaction ID for the payment
            $table->string('status'); // Status of the payment (e.g., pending, completed, failed)
            $table->dateTime('payment_date'); // Date and time when the payment was made
            $table->string('currency', 3)->default('USD'); // Currency of the payment, defaulting to USD
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
