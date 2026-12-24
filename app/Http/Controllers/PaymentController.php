<?php

namespace App\Http\Controllers;

use Stripe\Charge;
use Stripe\Stripe;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function paymentPage($booking_id)
    {
        $booking = Booking::findOrFail($booking_id);
        return view('users.payment', compact('booking'));
    }

    public function payment_process(Request $request, $booking_id)
    {
        $booking = Booking::findOrFail($booking_id);
        
        $currency = $request->currency;

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $charge = Charge::create([
            'amount' => $booking->total_price * 100, // convert to cents
            'currency' => $currency,
            'source' => $request->stripeToken,
            'description' => 'Payment for Booking #' . $booking->id,
        ]);

        Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->total_price,
            'payment_method' => 'stripe',
            'transaction_id' => $charge->id,
            'status' => $charge->status,
            'payment_date' => now(),
            'currency' => $currency,
        ]);

        $booking->update(['status' => 'paid']);

        return redirect()->route('tour')
            ->with('success', 'Payment successful!');
    }
}
