<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

Route::get('/', [BookingController::class, 'home']);

// Xem chi tiết phim kèm form đặt vé bên dưới
Route::get('/movie/{id}', [BookingController::class, 'movieDetails']);

// Luồng AI đặt vé 1 chạm (Giờ chỉ gọi từ Chatbot)
Route::get('/auto-book/{movie_id?}', [BookingController::class, 'autoBook']);

// Xử lý thanh toán và Lịch sử vé
Route::post('/confirm-payment', [BookingController::class, 'confirmPayment']);
Route::get('/my-tickets', [BookingController::class, 'myTickets']);

// Xử lý Chatbot Đặt vé
Route::post('/chat', [BookingController::class, 'processChat']);