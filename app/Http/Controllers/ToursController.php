<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Hotel;
use App\Models\Tours;
use App\Models\TourImages;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Requests\TourRequest;
use Illuminate\Support\Facades\Auth;


class ToursController extends Controller
{
    public function tour()
    {
        $tours = Tours::orderBy('id', 'desc')->get();
        return view('users.tours', compact('tours'));
        // return view('users.tours');
    }

    public function tour_detail($id)
    {
        $tours = Tours::with(['images', 'hotel', 'guide', 'driver'])->findOrFail($id);
        return view('users.tour_details', compact('tours'));
    }


    public function saved_tours()
    {
         $userId = Auth::user()->id;

    $notifications = Notification::with(['booking', 'user'])
        ->where('user_id', $userId)
        ->orderBy('created_at', 'desc')
        ->get();

    return view('users.user_noti', compact('notifications'));
    }


    //  Admin Site
    public function admin_tour()
    {
        $tours = Tours::orderBy('id', 'desc')->get();
        return view('admin.admin_tours', compact('tours'));
    }

    public function create_new_tour()
    {
        $driver = User::where('role', 'driver')->get();
        $guide = User::where('role', 'guide')->get();
        $hotel = Hotel::get();
        return view('admin.create_new_tour', compact('driver', 'guide', 'hotel'));
    }

    public function create_tour_post(TourRequest $request)
    {
        $validated = $request->validated();

        $coverFileName = null;
        if ($request->hasFile('cover_img') && $request->file('cover_img')->isValid()) {
            $coverFile = $request->file('cover_img');
            $coverFileName = uniqid() . '.' . $coverFile->getClientOriginalExtension();
            $coverFile->move(public_path('images/tour_cover_images'), $coverFileName);
        }

        $tour = Tours::create([
            'title'           => $validated['title'],
            'description'     => $validated['description'],
            'guide_id'        => $validated['guide'] ?? null,
            'driver_id'       => $validated['driver'] ?? null,
            'hotel_id'        => $validated['hotel']  ?? null,
            'duration'        => $validated['duration'],
            'price'           => $validated['price'],
            'cover_img'       => $coverFileName,
            'available_seats' => $validated['available_seats'],
            'start_time'      => $validated['start_date'],
            'end_time'        => $validated['end_date'],
            'type_of_tour'    => $validated['tot'],
        ]);

        if ($request->hasFile('tour_img')) {
            foreach ($request->file('tour_img') as $image) {
                if ($image->isValid()) {
                    $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('images/tour_images'), $imageName);

                    TourImages::create([
                        'tour_id'   => $tour->id,
                        'image_url' => $imageName,
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Tour created successfully!');
    }

    public function admin_tour_detail($id)
    {
        $tours = Tours::with(['images', 'hotel', 'guide', 'driver'])->findOrFail($id);

        // dd($tours);
        return view('admin.admin_tours_detail', compact('tours'));
    }

    public function delete_tours($id)
    {
        $tour = Tours::with('images')->findOrFail($id);

        // Delete image files from storage
        foreach ($tour->images as $image) {
            $filePath = public_path($image->image_url);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Delete related images from DB
        $tour->images()->delete();

        // Delete the travel info itself
        $tour->delete();

        return redirect('/admin-tours')->with('success', 'Travel information deleted successfully!');
    }


    public function admin_edit_tour($id)
    {
        $tour = Tours::with('images')->findOrFail($id);
        $drivers = User::where('role', 'driver')->get();
        $guides = User::where('role', 'guide')->get();
        return view('admin.admin_edit_tour', compact('tour', 'drivers', 'guides'));
    }

    public function admin_edit_tour_post(Request $request, $id)
    {
        $request->validate([
            'guide_id' => 'required|integer|exists:users,id',
            'driver_id' => 'required|integer|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after_or_equal:start_time',
            'available_seats' => 'nullable|integer|min:0',
            'type_of_tour' => 'nullable|string|max:255',
        ]);

        $tour = Tours::findOrFail($id);

        $tour->update($request->only([
            'guide_id', 'driver_id', 'title', 'description',
            'duration', 'price', 'start_time', 'end_time', 'available_seats', 'type_of_tour'
        ]));

        return back()->with('success', 'Tour updated successfully!');
    }
}
