<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\TravelInformation;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\TravelInformationRequest;

class TravelInformationController extends Controller
{
  public function travelInformation()
  {
    $travel_info = TravelInformation::with(['images'])
            ->orderBy('id', 'desc')
            ->paginate(10);
    return view('users.travelInfo', compact('travel_info'));
  }

  public function admin_travelInformation()
  {
    $travel_info = TravelInformation::with(['images'])
            ->orderBy('id', 'desc')
            ->paginate(10);
    return view('admin.admin_travelInfo', compact('travel_info'));
  }

  
  public function travel_info_details($id)
  {
    $travel_info = TravelInformation::with(['images'])->findOrFail($id);
    return view('admin.travelInfoDetails', compact('travel_info'));
  }

    public function user_travel_info_details($id)
  {
    $travel_info = TravelInformation::with(['images'])->findOrFail($id);
    return view('users.travelInfo_detail', compact('travel_info'));
  }

  public function admin_create_travelInformationPage()
  {
    return view('admin.admin_create_travelInfo');
  }

  public function create_travel_info(TravelInformationRequest $request)
  {
    //  dd($request->all(), $request->file('ti_img'));
    $travel = TravelInformation::create([
      'title' => $request->title,
      'description' => $request->description,
      'location' => $request->location,
      'latitude' => $request->latitude,
      'longitude' => $request->longitude,
    ]);

    if ($request->hasFile('ti_img')) {
      foreach ($request->file('ti_img') as $file) {
        if ($file->isValid()) {
          $userId    = Auth::id();
          $uniqueId  = Str::uuid()->toString();
          $extension = $file->getClientOriginalExtension();
          $filename  = "u{$userId}_{$uniqueId}.{$extension}";

          $file->move(public_path('images/t_infoImages'), $filename);

          $travel->images()->create([
            'image_path' => "images/t_infoImages/{$filename}",
          ]);
        }
      }
    }

    return redirect('/admin-travel-info')->with('success', 'Travel info uploaded successfully!');
  }

  public function delete_travel_info($id)
{
    $travel = TravelInformation::with('images')->findOrFail($id);

    // Delete image files from storage
    foreach ($travel->images as $image) {
        $filePath = public_path($image->image_path);
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // Delete related images from DB
    $travel->images()->delete();

    // Delete the travel info itself
    $travel->delete();

    return redirect('/admin-travel-info')->with('success', 'Travel information deleted successfully!');
}

 public function admin_edit_travelInformation($id)
  {
    $travel_info = TravelInformation::findOrFail($id);
    return view('admin.admin_edit_travelInfo', compact('travel_info'));
  }

  public function editTi(Request $request, $id)
  {
    $travel_info = TravelInformation::findOrFail($id);

    $request->validate([
      'title' => 'required|string|max:255',
      'description' => 'required|string',
    ]);

    $travel_info->update([
      'title' => $request->title,
      'description' => $request->description,
    ]);

    return redirect('/admin-travel-info')->with('success', 'Travel information updated successfully!');

  }
}
