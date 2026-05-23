<?php

use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about-us-project');
});

Route::get('/rooms',[RoomController::class, 'index'])->name('rooms.index');
Route::resource('rooms', RoomController::class);
