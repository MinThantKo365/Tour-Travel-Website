<?php

namespace App\Http\Controllers;

use App\Models\Tours;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DGController extends Controller
{
    public function dg_index()
    {
        $userId = Auth::id();

        $tours = Tours::with(['hotel', 'locations', 'bookings'])
            ->where(function ($q) use ($userId) {
                $q->where('guide_id', $userId)
                    ->orWhere('driver_id', $userId);
            })
            ->get();


        return view('dg.index', compact('tours'));
    }


    public function dg_profile_page()
    {
        return view('dg.dg_profile_page');
    }
}
