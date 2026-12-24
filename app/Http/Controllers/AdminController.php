<?php

namespace App\Http\Controllers;

use app\Models\User;
use App\Models\Blogs;
use App\Models\Booking;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\UserProfileRequest;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\AdminRequests\AddNewRequest;
use App\Models\TravelInformation;

class AdminController extends Controller
{
    public function admin_index()
    {
        $totalBookings = Booking::count();
        $totalRevenue = Booking::whereIn('status', ['paid', 'confirmed'])->sum('total_price');
        $totalConfirmed = Booking::where('status', 'confirmed')->count();
        $totalDeclined = Booking::where('status', 'declined')->count();

        $blogByMth = Blogs::select(
            DB::raw('DATE_FORMAT(created_at, "%M") as month'),
            DB::raw('COUNT(*) as totals'),
            DB::raw('MONTH(created_at) as month_number')
        )
            ->whereYear('created_at', now()->year)
            ->groupBy('month', 'month_number')
            ->orderBy('month_number')
            ->get();

        $blogMonths = $blogByMth->pluck('month');
        $blogTotals = $blogByMth->pluck('totals');

        $tiByMth = TravelInformation::select(
            DB::raw('DATE_FORMAT(created_at, "%M") as month'),
            DB::raw('COUNT(*) as totals'),
            DB::raw('MONTH(created_at) as month_number')
        )
            ->whereYear('created_at', now()->year)
            ->groupBy('month', 'month_number')
            ->orderBy('month_number')
            ->get();

        $tiMonths = $tiByMth->pluck('month');
        $tiTotals = $tiByMth->pluck('totals');

        return view('admin.home', compact('totalConfirmed', 'totalBookings', 'totalRevenue',
        'totalDeclined', 'blogByMth', 'blogMonths', 'blogTotals', 'tiMonths', 'tiTotals'));
    }

    public function adminUserPage()
    {
        $user_count = User::count();
        $users = User::whereNotIn('role', ['admin', 'super_admin'])->paginate(10);
        return view('admin.allUsers', compact(['users', 'user_count']));
    }

    public function deleteUser($id)
    {
        $userDelete = User::find($id);
        if ($userDelete) {
            $userName  = $userDelete->name;
            $userEmail = $userDelete->email;
            $userDelete->delete();
            return back()->with('success', "$userName ($userEmail) was deleted successfully");
        }
        return back()->with('error', 'User not found');
    }

    public function suspendUser($id)
    {
        $userSuspend = User::find($id);
        if ($userSuspend) {
            $userName                    = $userSuspend->name;
            $userEmail                   = $userSuspend->email;
            $userSuspend->account_status = "suspended";
            $userSuspend->update();
            return back()->with('success', "$userName ($userEmail) was suspended successfully");
        }
        return back()->with('error', 'User not found');
    }

    public function unsuspendUser($id)
    {
        $userSuspend = User::find($id);
        if ($userSuspend) {
            $userName                    = $userSuspend->name;
            $userEmail                   = $userSuspend->email;
            $userSuspend->account_status = "";
            $userSuspend->update();
            return back()->with('success', "$userName ($userEmail) was unsuspended successfully");
        }
        return back()->with('error', 'User not found');
    }

    public function all_admin()
    {
        $admin = User::whereIn('role', ['admin', 'super_admin'])->paginate(10);
        return view('admin.allAdmin', compact('admin'));
    }

    public function add_new_admin()
    {
        // $admin = User::whereIn('role',['admin','superAdmin'])->paginate(10);
        return view('admin.addNewAdmin');
    }

    public function add_new_admin_post(AddNewRequest $request)
    {
        // dd($request->all());
        $data['name']     = $request->name;
        $data['email']    = $request->email;
        $data['password'] = Hash::make($request->password);
        $data['role']     = $request->role;
        $user             = User::create($data);

        if ($user) {
            // return back()->with('success', "Create new admin $request->name({$request->email}) was successful.");
            return back()->with('success', "Create new account was successful.");
        }
        return back()->with(['error' => 'Registration failed. Please try again.']);
    }

    public function add_new_user()
    {

        return view('admin.addNewUser');
    }

    public function filter_user()
    {
        $user_count = User::whereIn('role', ['user'])->count();
        $users = User::whereIn('role', ['user'])->paginate(10);
        return view('admin.allUsers', compact('users', 'user_count'));
    }

    public function filter_driver()
    {
        $user_count = User::whereIn('role', ['driver'])->count();
        $users = User::whereIn('role', ['driver'])->paginate(10);
        return view('admin.allUsers', compact('users', 'user_count'));
    }

    public function filter_guide()
    {
        $user_count = User::whereIn('role', ['guide'])->count();
        $users = User::whereIn('role', ['guide'])->paginate(10);
        return view('admin.allUsers', compact('users', 'user_count'));
    }

    public function add_new_user_post(AddNewRequest $request)
    {
        // dd($request->all());
        $data['name']     = $request->name;
        $data['email']    = $request->email;
        $data['password'] = Hash::make($request->password);
        $data['role']     = $request->role;
        $user             = User::create($data);

        if ($user) {
            // return back()->with('success', "Create new admin $request->name({$request->email}) was successful.");
            return back()->with('success', "Create new account was successful.");
        }
        return back()->with(['error' => 'Registration failed. Please try again.']);
    }

    public function admin_profile_page($id)
    {
        $id   = Auth::user()->id;
        // $user = User::find($id)->first();
        return view('admin.adminProfilePage');
    }

    public function edit_profile(UserProfileRequest $request, $id)
    {
        $adminData               = User::where('id', AUTH::user()->id)->first();
        $adminData->name         = $request->name;
        $adminData->email        = $request->email;
        $adminData->address      = $request->address;
        $adminData->phone_number = $request->phone_number;

        // dd($request->all());

        if ($request->hasFile('profile_img')) {
            $file     = $request->file('profile_img');
            $fileName = uniqid() . '.' . $file->getClientOriginalExtension(); //make unique name
            $file->move(public_path('profile_images'), $fileName);
            if ($adminData->profile_img && $adminData->profile_img != 'default.jpg') {
                $oldFilePath = public_path('profile_images/' . $adminData->profile_img);
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }

            $adminData->profile_img = $fileName;
        }

        $adminData->update();

        return back()->with(['success' => 'Profile updated successful.']);
    }

    public function search_user_email(Request $request)
    {
        $request->validate([
            'user_search_btn' => 'required',
        ]);

        $users = User::whereNotIn('role', ['admin', 'super_admin'])
            ->whereIn('role', ['user', 'driver', 'guide'])
            ->where('email', 'LIKE', '%' . $request->user_search_btn . '%')
            ->paginate(10);

        $user_count = User::whereNotIn('role', ['admin', 'super_admin'])
            ->whereIn('role', ['user', 'driver', 'guide'])
            ->where('email', 'LIKE', '%' . $request->user_search_btn . '%')
            ->count();

        if ($users) {
            return view('admin.allUsers', compact('users', 'user_count'));
        }
    }
}
