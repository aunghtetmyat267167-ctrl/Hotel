<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AmenityController;
// ဒီနေရာမှာ အကြီးအသေး သေချာပြင်ပေးထားပါတယ်
use App\Http\Controllers\Auth\AuthController; 

// ၁။ Homepage ကို Rooms စာမျက်နှာသို့ Redirect လုပ်ခြင်း
Route::get('/', function () {
    return redirect()->route('rooms.index');
});

// ၂။ Resource Routes
Route::resource('rooms', RoomController::class);
Route::resource('bookings', BookingController::class);
Route::resource('amenities', AmenityController::class);


// web.php ထဲမှာ ဒီလိုဖြစ်ရပါမယ်
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

