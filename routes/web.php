<?php

use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserLoginLogController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\GuestBookingController;
use App\Http\Controllers\PayMongoWebhookController;
use App\Http\Controllers\MyBookingController;
use App\Http\Controllers\GuestPaymentController;
use App\Http\Controllers\DoorLogController;
use App\Models\Document;

Route::group(['middleware' => 'preventBackHistory'], function () {

    Route::get('/', function () {
        return view('auth.login');
    });

    Route::middleware(['auth'])->group(function () {

        //     Route::get('two-factor', [TwoFactorController::class, 'index'])->name('two-factor.index');
        //     Route::post('two-factor', [TwoFactorController::class, 'verify'])->name('two-factor.verify');

        //   });

        //     Route::middleware(['auth', 'twofactor'])->group(function () {

        Route::get('/dashboard', function () {
            return view('dashboard');
        })->middleware(['auth', 'verified'])->name('dashboard');


        Route::put('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.updateProfile');

        Route::post('/profile/update', [ProfileController::class, 'updateProfilePicture'])->name('profile.updateProfilePicture');
        Route::post('/profile/reset', [ProfileController::class, 'resetProfilePicture'])->name('profile.resetProfilePicture');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');

        Route::get('/user/profile', [UserController::class, 'profile'])->name('user.profile');
        Route::get('/dashboard', [AccountController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [AccountController::class, 'showAccount'])->name('dashboard');

        Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
        Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
        Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
        Route::get('/users', [UserController::class, 'index'])->name('user.index');
        Route::resource('users', UserController::class);

        Route::post('/users', [UserController::class, 'store'])->name('user.store');
        Route::get('/users/create', [UserController::class, 'create'])->name('user.create');
        Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users', [UserController::class, 'index'])->name('user.index');
        Route::post('/user/store', [UserController::class, 'store'])->name('user.store');

        Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

        Route::get('/user-logs', [UserLoginLogController::class, 'userLogs'])->name('userlogs');


        Route::get('/dashboard', [AccountController::class, 'dashboard'])->name('account');

        Route::get('/events', [EventController::class, 'getEvents']);
        Route::post('/events', [EventController::class, 'storeEvent']);
        Route::delete('/events/{id}', [EventController::class, 'deleteEvent']);

        Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');


        Route::resource('hotels', HotelController::class);
        Route::get('/hotels', [HotelController::class, 'index'])->name('hotels');

        Route::resource('rooms', RoomController::class);
        Route::get('/room', [RoomController::class, 'index'])->name('room');
        Route::post('/room', [RoomController::class, 'store'])->name('room.store');
        Route::delete('/room/{room}', [RoomController::class, 'destroy'])->name('room.destroy');

        Route::resource('roomtypes', RoomTypeController::class);
        Route::get('/roomtype', [RoomTypeController::class, 'index'])->name('roomtype');
        Route::post('/roomtypes', [RoomTypeController::class, 'store'])->name('roomtypes.store');
        Route::get('/roomtypes', [RoomTypeController::class, 'index'])->name('roomtypes.index');


        Route::resource('bookings', BookingController::class);
        Route::get('/booking', [BookingController::class, 'index'])->name('booking');

        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
        Route::put('/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');

        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');

        // // Route::post('/bookings/gcash-redirect', [BookingController::class, 'gcashRedirect'])->name('bookings.gcash.redirect');

        // Route::get('/booking/success', function () {
        //     return Redirect::route('booking')->with('success', 'Payment completed successfully.');
        // })->name('bookings.success');

        // Route::get('/booking/failed', function () {
        //     return Redirect::route('booking')->with('error', 'Payment failed. Please try again.');
        // })->name('bookings.failed');

        // Route::post('/paymongo/webhook', [PayMongoWebhookController::class, 'handle'])->name('paymongo.webhook');

        Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');

        Route::put('/bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export/{type}/{format}', [ReportController::class, 'export'])->name('reports.export');
        Route::get('/reports/bookings', [ReportController::class, 'index'])->name('reports.bookings');

        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
        Route::get('/report/bookings', [ReportController::class, 'loadBookings'])->name('reports.bookings.load');
        Route::get('/report/payments', [ReportController::class, 'loadPayments'])->name('reports.payments.load');
        Route::get('/report/users', [ReportController::class, 'loadUsers'])->name('reports.users.load');
        Route::get('/report/rooms', [ReportController::class, 'loadRooms'])->name('reports.rooms.load');

        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/bookings', [ReportController::class, 'bookings'])->name('bookings');
            Route::get('/revenue', [ReportController::class, 'revenue'])->name('revenue');
            Route::get('/guests', [ReportController::class, 'guests'])->name('guests');
            Route::get('/rooms', [ReportController::class, 'rooms'])->name('rooms');
        });

        Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
        Route::post('/messages/{id}/reply', [ReplyController::class, 'store'])->name('replies.store');


        Route::get('/guest-booking', [GuestBookingController::class, 'index'])->name('guest.booking');
        Route::get('/guest/booking', [GuestBookingController::class, 'index'])->name('guest.booking');
        Route::post('/guest/bookings', [GuestBookingController::class, 'store'])->name('bookings.store');

        Route::get('/my-bookings', [MyBookingController::class, 'index'])->name('mybookings.index');
        Route::get('/mybooking', [MybookingController::class, 'index'])->name('mybooking');

        Route::get('/user/staff', [StaffController::class, 'staff'])->name('user.staff');
        Route::get('/user/profile', [UserController::class, 'profile'])->name('user.profile');

        Route::get('/payments/{id}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
        Route::get('/my-payment', [GuestPaymentController::class, 'index'])->name('my.payment');

        Route::get('/doorlogs', [DoorLogController::class, 'index'])->name('doorlogs');

        Route::get('/guest-booking', function () {
            return view('guestbooking');
        })->name('guest.booking');
    });


    require __DIR__ . '/auth.php';
});
