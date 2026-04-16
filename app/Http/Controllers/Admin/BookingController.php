<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'car'])->latest();

        // Property 15: Filter status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(15);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'car', 'car.primaryImage']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function confirm(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->withErrors(['error' => 'Hanya booking pending yang dapat dikonfirmasi']);
        }

        $booking->update(['status' => 'confirmed']);
        return back()->with('success', 'Booking berhasil dikonfirmasi');
    }

    public function complete(Booking $booking)
    {
        if ($booking->status !== 'active' && $booking->status !== 'confirmed') {
            return back()->withErrors(['error' => 'Hanya booking aktif atau terkonfirmasi yang dapat diselesaikan']);
        }

        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'completed']);
            $booking->car->update(['status' => 'available']);
        });

        return back()->with('success', 'Booking berhasil diselesaikan');
    }

    public function cancel(Booking $booking)
    {
        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->withErrors(['error' => 'Booking tidak dapat dibatalkan']);
        }

        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'cancelled']);
            $booking->car->update(['status' => 'available']);
        });

        return back()->with('success', 'Booking berhasil dibatalkan');
    }
}
