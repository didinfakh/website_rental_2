<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_cars' => Car::count(),
            'active_bookings' => Booking::whereIn('status', ['confirmed', 'active'])->count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_revenue' => Booking::where('status', 'completed')->sum('total_price'),
        ];

        $recent_bookings = Booking::with(['user', 'car'])->latest()->take(5)->get();

        return view('admin.dashboard.index', compact('stats', 'recent_bookings'));
    }
}
