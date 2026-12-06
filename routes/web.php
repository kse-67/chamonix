<?php
use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminMiddleware; // <-- ДОБАВЛЕНА ЭТА СТРОКА

Route::get('/', function () { return view('home'); });
Route::get('/skipass', function () { return view('skipass'); });
Route::get('/equipment', function () { return view('equipment'); });
Route::get('/slopes', function () { return view('slopes'); });
Route::get('/about', function () { return view('about'); });
Route::get('/login', function () { return view('login'); });
Route::get('/register', function () { return view('register'); });
Route::get('/cabinet', function () { return view('cabinet'); });

// ЗАЩИЩЕННЫЙ МАРШРУТ АДМИНКИ
Route::get('/admin', function () { return view('admin'); })->middleware(AdminMiddleware::class); // <-- ИЗМЕНЕНО ЗДЕСЬ

Route::get('/booking', function () { return view('booking'); });

// API
Route::get('/api/skipasses', [App\Http\Controllers\ApiController::class, 'getSkipasses']);
Route::get('/api/equipment', [App\Http\Controllers\ApiController::class, 'getEquipment']);
Route::get('/api/slopes', [App\Http\Controllers\ApiController::class, 'getSlopes']);
Route::post('/api/booking', [App\Http\Controllers\ApiController::class, 'saveBooking']);

// Авторизация
Route::post('/api/register', [ApiController::class, 'register']);
Route::post('/api/login', [ApiController::class, 'login']);

// Заказы
Route::get('/api/bookings', [ApiController::class, 'getBookings']);
Route::get('/api/user-bookings', [ApiController::class, 'getUserBookings']);
Route::post('/api/bookings/{id}/status', [ApiController::class, 'updateBookingStatus']);