<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UserController extends Controller
{
    // use Queueable;

    public function index()
    {
        return view('users.index');
    }

    public function login()
    {
        return view('users.login');
    }

    private function loginRequest(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);
    }

    public function loginPost(LoginRequest $request)
    {

        $request->validated();
        // $request is already validated
        // $this->loginRequest($request);
        $user = User::where('email', $request->email)->first();
        if ($user && $user->account_status == 'suspended') {
            return back()->with(['error' => 'Your account was suspended!!!']);
        } else if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->role == 'admin' || $user->role == 'super_admin') {
                return redirect()->route('admin_home')->with('success', 'Welcome to the admin dashboard.');
            } else if ($user->role == 'guide' || $user->role == 'driver') {
                return redirect()->route('dg_index')->with('success', 'Welcome to the admin dashboard.');
            } else {
                return redirect()->route('home')->with('success', 'Welcome to the admin dashboard.');
            }
        }
        return back()->with(['error' => 'Invalid credentials. Please try again.']);
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return view('users.index');
    }
    //Account signup
    public function register()
    {
        return view('users.register');
    }

    public function registerPost(RegisterRequest $request)
    {
        // $this->registerRequest($request);

        $data['name']     = $request->name;
        $data['email']    = $request->email;
        $data['password'] = Hash::make($request->password);
        $data['roles']    = 'user';
        $user             = User::create($data);

        if ($user) {
            return redirect()->route('login')->with('success', 'Registration was successful and please login.');
        }
        return back()->withErrors(['errors' => 'Registration failed. Please try again.']);
    }

    // Profile
    public function userProfile()
    {
        return view('users.userProfile');
    }

    // Forget Password Start
    public function ShowForgotPwd()
    {
        return view('users.forget_password');
    }

    private function forgotPwdRequest(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users',
        ]);
    }

    public function forgotPwdPost(Request $request)
    {
        $this->forgotPwdRequest($request);
        $user = User::where('email', $request->email)->first();
        if ($user && $user->account_status == 'suspended') {
            return back()->with('error', 'Your account has been suspended!');
        } else {
            $token = Str::random(64);

            DB::table('password_resets')->insert([
                'email'      => $request->email,
                'token'      => $token,
                'created_at' => Carbon::now(),
            ]);
            $email = $request->email;

            Mail::to($email)
                ->queue(new \App\Mail\ForgetPwdMail($token, $email));

            return back()->with('success', 'We have e-mailed your password reset link!');
        }
    }

    public function displayResetPasswordForm($token, $email)
    {
        return view('users.reset_password', ['token' => $token, 'email' => $email]);
    }

    public function submitResetPassword(ResetPasswordRequest $request)
    {

        $updatePassword = DB::table('password_resets')
            ->where([
                'email' => $request->email,
                'token' => $request->token,
            ])
            ->first();

        if (! $updatePassword) {
            return back()->withInput()->with('error', 'Invalid token!');
        }

        User::where('email', $request->email)
            ->update(['password' => Hash::make($request->password)]);

        DB::table('password_resets')->where(['email' => $request->email])->delete();

        // return redirect('/LMC/login')->with('success', 'Your password has been changed!');
        return redirect()->to(route('login'))->with('success', 'Your password has been changed!');
    }

    // Change Password

    public function change_password(ChangePasswordRequest $request)
    {

        $email = Auth::user()->email;

        if ($email) {
            // dd($request->all());
            User::where('email', $email)
                ->update(['password' => Hash::make($request->password)]);

            return back()->with(['success' => 'Password changes successful.']);
        }
    }



    public function error_401()
    {
        return view("errors.401");
    }
}
