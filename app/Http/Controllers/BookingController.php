<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index()
    {
        // Property 11: Only user's bookings
        $bookings = auth()->user()->bookings()->with('car')->latest()->paginate(10);
        return view('bookings.index', compact('bookings'));
    }

    public function create(Car $car)
    {
        if (!$car->isAvailable()) {
            return redirect()->route('cars.show', $car)->with('error', 'Mobil tidak tersedia');
        }

        return view('bookings.create', compact('car'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'notes' => 'nullable|string',
        ], [
            'start_date.after_or_equal' => 'Tanggal mulai tidak boleh di masa lalu',
            'end_date.after' => 'Tanggal selesai harus setelah tanggal mulai',
        ]);

        $car = Car::findOrFail($request->car_id);

        try {
            $booking = $this->bookingService->createBooking(auth()->user(), $car, $request->all());
            return redirect()->route('bookings.show', $booking)->with('success', 'Booking berhasil dibuat');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function show(Booking $booking)
    {
        // Property 10: Display all details
        if ($booking->user_id !== auth()->id()) abort(403);
        $booking->load(['car', 'car.primaryImage']);
        return view('bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        // Property 12: Cancel booking
        if ($booking->user_id !== auth()->id()) abort(403);

        try {
            $this->bookingService->cancelBooking($booking);
            return back()->with('success', 'Booking berhasil dibatalkan');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
