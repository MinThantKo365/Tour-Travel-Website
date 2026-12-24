<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Hotel;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\RoomRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\HotelRequest;
use Illuminate\Support\Facades\Auth;

class HotelController extends Controller
{
    public function admin_hotel()
    {
        $hotel = DB::table('hotels')->orderBy('id', 'desc')
            ->paginate(2);

        // dd($hotel);
        return view('admin.admin_hotel', compact('hotel'));
    }
    public function admin_create_hotel()
    {
        return view('admin.admin_create_hotel');
    }
    public function createHotel(HotelRequest $request)
    {
        $hotel = new Hotel();
        $hotel->name        = $request->name;
        $hotel->description = $request->description;
        $hotel->address     = $request->address;
        $hotel->hotel_latitude    = $request->latitude;
        $hotel->hotel_longitude   = $request->longitude;
        $hotel->phone       = $request->phone;
        $hotel->email       = $request->email;

        if ($request->hasFile('h_image') && $request->file('h_image')->isValid()) {
            $file     = $request->file('h_image');
            $fileName = uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('images/hotel_images'), $fileName);
            $hotel->image = $fileName;
        }

        $hotel->save();

        return back()->with('success', 'Hotel created successfully');
    }

    public function admin_manage_hotel($id)
    {
        // $hotel = Hotel::findOrFail($id);
        $items = Hotel::with('rooms')->where('id', $id)->get();
        $rooms = Room::where('hotel_id', $id)->get();
        return view('admin.admin_detail_hotel', compact('items', 'rooms'));
    }
    public function addRoom($id)
    {
        $hotel = Hotel::findOrFail($id);
        return view('admin.admin_add_room', compact('hotel'));
    }

    public function addRoomPost($id, RoomRequest $request)
    {
        $hotel = Hotel::findOrFail($id);

        $room = new Room();
        $room->hotel_id = $hotel->id;
        $room->room_number = $request->name;
        $room->room_type = $request->room_type;
        $room->capacity = $request->capacity;
        $room->price_per_night = $request->price_per_night;
        $room->status = 'available';

        if ($request->hasFile('image_path') && $request->file('image_path')->isValid()) {
            $file = $request->file('image_path');
            $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/room_images'), $fileName);
            $room->image_path = $fileName;
        }

        $room->save();

        return back()->with('success', 'Room added successfully');
    }


    public function editHotel($id)
    {
        $hotel = Hotel::findOrFail($id);
        return view('admin.admin_edit_hotel', compact('hotel'));
    }

    public function deleteHotel($id)
    {
        $hotel = Hotel::findOrFail($id);
        $hotel->delete();

        return redirect('/admin-hotel-page')->with('success', 'Hotel deleted successfully!');
    }


    public function editHotelPost(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
        ]);
        $hotel = Hotel::findOrFail($id);
        $hotel->name        = $request->name;
        $hotel->description = $request->description;
        $hotel->phone       = $request->phone;
        $hotel->email       = $request->email;
        $hotel->save();
        return back()->with('success', 'Hotel updated successfully');
    }
    public function deleteRoom($id)
    {
        $room = Room::findOrFail($id); // Find the room by ID
        $room->delete(); // Delete it

        return redirect()->back()->with('success', 'Room deleted successfully!');
    }


    public function disableStatus() {}

    public function user_hotel()
    {
        $hotel = DB::table('hotels')->orderBy('id', 'desc')
            ->paginate(2);

        return view('users.hotel', compact('hotel'));
    }

    public function user_hotel_detail($id)
    {
        $items = Hotel::with('rooms')->where('id', $id)->get();
        $rooms = Room::where('hotel_id', $id)->get();
        return view('users.hotel_detail', compact('items', 'rooms'));
    }
}
