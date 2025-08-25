<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard;
use App\Livewire\RoomManager;
use App\Livewire\BookingManager;
use App\Livewire\CustomerManager;

Route::get('/', Dashboard::class);
Route::get('/rooms', RoomManager::class);
Route::get('/bookings', BookingManager::class);
Route::get('/customers', CustomerManager::class);