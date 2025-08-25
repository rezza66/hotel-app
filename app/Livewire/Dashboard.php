<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Customer;

class Dashboard extends Component
{
    public function render()
    {
        $stats = [
            'total_rooms' => Room::count(),
            'available_rooms' => Room::where('status', 'available')->count(),
            'occupied_rooms' => Room::where('status', 'occupied')->count(),
            'total_bookings' => Booking::count(),
            'active_bookings' => Booking::whereIn('status', ['confirmed', 'checked_in'])->count(),
            'total_customers' => Customer::count(),
        ];

        $recent_bookings = Booking::with(['customer', 'room'])
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.dashboard', compact('stats', 'recent_bookings'))
        ->layout('layouts.app');
    }
}