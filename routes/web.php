<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DGController;
use App\Http\Controllers\RentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BlogsController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\ToursController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TravelHistoryController;
use App\Http\Controllers\TravelInformationController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [UserController::class, 'index'])->name('home');
Route::middleware('guest')->group(function () {
    //login
    Route::get('/login', [UserController::class, 'login'])->name('login');
    Route::post('/login', [UserController::class, 'loginPost'])->name('loginPost');

    //register
    Route::get('/register', [UserController::class, 'register'])->name('register');
    Route::post('/register', [UserController::class, 'registerPost'])->name('registerPost');
});

// Access Only for login user
Route::middleware(['auth_check'])->group(function () {
    // Logout
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');

    // change_password
    Route::post('/profile-edited/{id}', [AdminController::class, 'edit_profile'])->name('edit_profile');

    // Profile
    Route::get('/user-profile', [UserController::class, 'userProfile'])->name('userProfile');

    // History
    Route::get('/history-page', [BookingController::class, 'history'])->name('history');

    // Tours 
    Route::get('/notification', [ToursController::class, 'saved_tours'])->name('saved_tours');
    Route::get('/detail-tour/{id}', [ToursController::class, 'tour_detail'])->name('tour_detail');


    // Booking 
    Route::get('/booking-tour/{id}', [BookingController::class, 'booking_page'])->name('booking_page');
    Route::post('/booking-tour/{id}', [BookingController::class, 'booking_post'])->name('booking_post');
    Route::get('/booking-detail/{id}/notification/{b_id}', [BookingController::class, 'user_booking_details'])->name('user_booking_details');

    // Payment
    Route::get('/payment-page/{booking}', [PaymentController::class, 'paymentPage'])->name('paymentPage');
    Route::post('/payment/{booking}', [PaymentController::class, 'payment_process'])->name('payment_process');

    // Hotel
    Route::get('/user-hotel', [HotelController::class, 'user_hotel'])->name('user_hotel');
    Route::get('/user-hotel-detail/{id}', action: [HotelController::class, 'user_hotel_detail'])->name('user_hotel_detail');

    // Change Password
    Route::post('/change_password', [UserController::class, 'change_password'])->name('change_password');

    // Create BLog editBlogPost
    Route::get('/create-blogs-page', [BlogsController::class, 'createBlogPage'])->name('createBlogPage');
    Route::post('/create-blogs-page', [BlogsController::class, 'createBlogPost'])->name('createBlogPost');

    Route::post('/create-blogs-page/give-stars/{id}', [BlogsController::class, 'toggleStar'])->name('toggleStar');
    Route::post('/create-blogs-page/add-comment/{id}', [BlogsController::class, 'addComment'])->name('addComment');

    Route::get('/edit-blogs-page/{id}', [BlogsController::class, 'editBlogPage'])->name('editBlogPage');
    Route::post('/create-blogs-page/{id}', [BlogsController::class, 'editBlogPost'])->name('editBlogPost');
        Route::get('/delete-blogs-page/{id}', [BlogsController::class, 'deleteBlog'])->name('deleteBlog');

    // submitMsg
    Route::post('/submit-contact', [ContactController::class, 'submitMsg'])->name('submitMsg');

    // Driver andGuide  
    Route::get('/dg-index-page', [DGController::class, 'dg_index'])->name('dg_index');
    Route::get('/dg-profile-page', [DGController::class, 'dg_profile_page'])->name('dg_profile_page');
    // Route::get('/dg-booking-page', [DGController::class, 'dg_booking'])->name('dg_booking');
});

//Blog
Route::get('/blogs-page', [BlogsController::class, 'blog'])->name('blog');

//Contact Us
Route::get('/contactUs-page', [ContactController::class, 'contactUs'])->name('contactUs');

//Rents
Route::get('/rents-page', [RentController::class, 'rent'])->name('rent');

//Tours
Route::get('/tours-page', [ToursController::class, 'tour'])->name('tour');

//Travel Information user_travel_info_details
Route::get('/travel-info-page', [TravelInformationController::class, 'travelInformation'])->name('travelInformation');
Route::get('/travel-info-detail-page/{id}', [TravelInformationController::class, 'user_travel_info_details'])->name('user_travel_info_details');

// Forget Password
Route::get('/forgot-password-page', [UserController::class, 'ShowForgotPwd'])->name('forgotPWD');
Route::post('/forgot-password-page', [UserController::class, 'forgotPwdPost'])->name('forgotPwdPost');
Route::get('/reset-password/{token}/email={email}', [UserController::class, 'displayResetPasswordForm'])->name('resetGet');
Route::post('/reset-password', [UserController::class, 'submitResetPassword'])->name('resetPost');

// ____________________________________________________________________________________________________________________________________________
// admin web
Route::middleware(['role'])->group(function () {
    Route::get('/admin', [AdminController::class, 'admin_index'])->name('admin_home');

    // User Page
    Route::get('/all-users-page', [AdminController::class, 'adminUserPage'])->name('adminUserPage');
    Route::get('/create-new-user-account', [AdminController::class, 'add_new_user'])->name('add_new_user');
    Route::post('/create-new-user-account', [AdminController::class, 'add_new_user_post'])->name('add_new_user_post');
    // User Delete
    Route::get('/all-users-page/deleteID={id}', [AdminController::class, 'deleteUser'])->name('deleteUser');

    // User Status
    Route::get('/all-users-page/suspendID={id}', [AdminController::class, 'suspendUser'])->name('suspendUser');
    Route::get('/all-users-page/unsuspendID={id}', [AdminController::class, 'unsuspendUser'])->name('unsuspendUser');
    // All admin page
    Route::get('/all-admin', [AdminController::class, 'all_admin'])->name('all_admin');

    // Add new admin Page
    Route::get('/create-new-admin-account', [AdminController::class, 'add_new_admin'])->name('add_new_admin');
    Route::post('/create-new-admin-account', [AdminController::class, 'add_new_admin_post'])->name('add_new_admin_post');

    // Profile page
    Route::get('/admin-profile-page_id={id}', [AdminController::class, 'admin_profile_page'])->name('admin_profile_page');

    // filter user

    Route::get('/all-users-page/filter-users', [AdminController::class, 'filter_user'])->name('filter_user');
    Route::get('/all-users-page/filter-driver', [AdminController::class, 'filter_driver'])->name('filter_driver');
    Route::get('/all-users-page/filter-guide', [AdminController::class, 'filter_guide'])->name('filter_guide');
    Route::get('/all-users-page/search_user_email', [AdminController::class, 'search_user_email'])->name('search_user_email');

    // Admin Contact Message
    Route::get('/contactMessage', [ContactController::class, 'adminContactMsg'])->name('adminContactMsg');
    Route::get('/delete-contact-message/id={id}', [ContactController::class, 'deleteContactMsg'])->name('deleteContactMsg');

    // Admin Blog admin_suspend_blog
    Route::get('/admin-blog', [BlogsController::class, 'admin_blog'])->name('admin_blog');
    Route::post('/admin_suspend_blog/{id}', [BlogsController::class, 'admin_suspend_blog'])->name('admin_suspend_blog');
    Route::post('/admin_unsuspend_blog/{id}', [BlogsController::class, 'admin_unsuspend_blog'])->name('admin_unsuspend_blog');

    //  Travel Info travel_info_details
    Route::get('/admin-travel-info', [TravelInformationController::class, 'admin_travelInformation'])->name('admin_travelInformation');
    Route::get('/admin-travel-info/create-travel-info', [TravelInformationController::class, 'admin_create_travelInformationPage'])->name('admin_create_travelInformationPage');
    Route::post('/admin-travel-info/create-travel-info', [TravelInformationController::class, 'create_travel_info'])->name('create_travel_info');
    Route::get('/admin-travel-info_details/{id}', [TravelInformationController::class, 'travel_info_details'])->name('travel_info_details');
    Route::get('/delete-travel-info/{id}', [TravelInformationController::class, 'delete_travel_info'])->name('delete_travel_info');
    Route::get('/admin-edit-travel-info/{id}', [TravelInformationController::class, 'admin_edit_travelInformation'])->name('admin_edit_travelInformation');
    Route::post('/admin-edit-travel-info/{id}', [TravelInformationController::class, 'editTi'])->name('editTi');



    // Admin Tours admin_edit_tour
    Route::get('/admin-tours', [ToursController::class, 'admin_tour'])->name('admin_tour');
    Route::get('/create-tour-page', [ToursController::class, 'create_new_tour'])->name('create_new_tour');
    Route::post('/create-tour', [ToursController::class, 'create_tour_post'])->name('create_tour_post');
    Route::get('/admin-tours/detail_id={id}', [ToursController::class, 'admin_tour_detail'])->name('admin_tour_detail');
    Route::get('/delete-tours/{id}', [ToursController::class, 'delete_tours'])->name('delete_tours');
    Route::get('/admin-edit-tours/{id}', [ToursController::class, 'admin_edit_tour'])->name('admin_edit_tour');
    Route::post('/admin-edit-tours/{id}', [ToursController::class, 'admin_edit_tour_post'])->name('admin_edit_tour_post');


    // Hotel createHotel
    Route::get('/admin-hotel-page', [HotelController::class, 'admin_hotel'])->name('admin_hotel');
    Route::get('/create-admin-hotel-page', [HotelController::class, 'admin_create_hotel'])->name('create_admin_hotel');
    Route::post('/create-admin-hotel-page', [HotelController::class, 'createHotel'])->name('create_hotel');
    Route::get('/admin-detail-hotel/{id}', [HotelController::class, 'admin_manage_hotel'])->name('admin_manage_hotel');
    Route::post('/admin-edit-hotel/{id}', [HotelController::class, 'editHotelPost'])->name('editHotelPost');
    Route::get('/delete-hotel/{id}', [HotelController::class, 'deleteHotel'])->name('deleteHotel');
    // Room editHotel
    Route::get('/admin-add-room/{id}', [HotelController::class, 'addRoom'])->name('addRoom');
    Route::get('/admin-edit-room/{id}', [HotelController::class, 'deleteRoom'])->name('deleteRoom');
    Route::get('/admin-edit-hotel/{id}', [HotelController::class, 'editHotel'])->name('editHotel');
    Route::post('/admin-room-add/{id}', [HotelController::class, 'addRoomPost'])->name('add_room_post');

    // Booking booking_confirm
    Route::get('/admin-booking', [BookingController::class, 'admin_booking'])->name('admin_booking');
    Route::get('/admin-booking-detail/{id}', [BookingController::class, 'admin_booking_detail'])->name('admin_booking_detail');

    Route::get('/booking_confirm/{id}', [BookingController::class, 'booking_confirm'])->name('booking_confirm');
    Route::post('/booking_decline/{id}', [BookingController::class, 'booking_decline'])->name('booking_decline');
});



// Errors Page admin_tour

Route::get('/error-401', [UserController::class, 'error_401'])->name('error_401');
