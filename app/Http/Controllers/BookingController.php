<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Hotel;
use App\Models\Tours;
use App\Models\Booking;
use App\Models\BookingRoom;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\BookingRequest;

class BookingController extends Controller
{
    public function admin_booking()
    {
        $booking_count = Booking::with(['user', 'tour', 'room', 'payments'])->orderBy('id', 'desc')->count();
        // dd($booking);
        $booking = Booking::with(['user', 'tour', 'room', 'payments'])->orderBy('id', 'desc')->paginate(15);
        // dd($booking);
        return view('admin.admin_booking', compact('booking', 'booking_count'));
    }

    public function admin_booking_detail($id)
    {
        $booking = Booking::with(['user', 'tour', 'room', 'payments'])->findOrFail($id);
        // dd($booking);
        return view('admin.admin_booking_detail', compact('booking'));
    }

    public function booking_confirm($id)
    {
        // 1. Get booking
        $booking = Booking::findOrFail($id);

        // 2. Update booking status (change to what you want)
        $booking->status = 'confirmed';  // example new status
        $booking->save();

        // 3. Create notification for that booking user
        Notification::create([
            'user_id'    => $booking->user_id, // booking owner's user_id
            'booking_id' => $booking->id,
            'title' => 'Booking Confirmed',
            'type'       => 'Your booking status was updated to confirmed.',
            'is_read'    => false,
        ]);

        return back()->with('success', 'Booking updated & notification sent!');
    }

    public function booking_decline(Request $request, $id)
    {
        // 1. Get booking
        $booking = Booking::findOrFail($id);

        // 2. Update booking status
        $booking->status = 'declined';
        $booking->save();

        // 3. Create notification for that booking user
        Notification::create([
            'user_id'    => $booking->user_id, // booking owner's user_id
            'booking_id' => $booking->id,
            'title'      => 'Booking Decline',
            'type'       => $request->reason ?? 'Your booking status was updated to declined.',
            'is_read'    => false,
        ]);

        return back()->with('success', 'Booking declined & notification sent!');
    }



    public function booking_page($id)
    {
        $user = Auth::user();
        $data = Tours::with(['hotel.rooms'])->findOrFail($id);
        // dd($data);
        return view('users.booking', compact('data', 'user'));
    }

    public function booking_post(BookingRequest $request, $id)
    {
        $user = Auth::user();
        if ($user->phone_number == null && $user->address == null) {
            return back()->withErrors(['errors' => 'Please update your user information in your profile before booking.']);
        } else {
            $tour = Tours::findOrFail($id);

            $total_price = 0;
            foreach ($request->rooms as $room_id => $qty) {
                if ($qty > 0) {
                    $room = Room::find($room_id);
                    if ($room) {
                        $total_price += $tour->price + ($room->price_per_night * $qty);
                    }
                }
            }
            $booking = Booking::create([
                'user_id' => Auth::user()->id,
                'tour_id' => $tour->id,
                'booking_date' => $request->booking_date,
                'number_of_people' => $request->number_of_people,
                'total_price' => $total_price,
                'status' => 'pending',
            ]);
            // dd($booking);

            foreach ($request->rooms as $room_id => $qty) {
                if ($qty > 0) {
                    BookingRoom::create([
                        'booking_id' => $booking->id,
                        'room_id' => $room_id,
                        'total_room' => $qty,
                    ]);
                }
            }

            return redirect()->route('paymentPage', $booking->id);
        }
    }

    public function history()
    {
        $userId = Auth::user()->id;

        $bookings = Booking::with(['room', 'payments'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('users.history', compact('bookings'));
    }

    public function user_booking_details($id, $b_id)
    {
        // Find the notification and mark as read
        $noti = Notification::where('id', $b_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $noti->update(['is_read' => true]);

        // Load the booking
        $userId = Auth::id();
        $booking = Booking::with(['tour', 'room', 'payments'])
            ->where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        return view('users.user_booking_details', compact('booking'));
    }
}
