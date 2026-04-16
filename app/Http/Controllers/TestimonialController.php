<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function create(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) abort(403);
        if ($booking->status !== 'completed') abort(403);
        if ($booking->testimonial()->exists()) return redirect()->route('bookings.show', $booking);

        return view('testimonials.create', compact('booking'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10',
        ], [
            'rating.min' => 'Rating harus antara 1 dan 5',
            'rating.max' => 'Rating harus antara 1 dan 5',
            'comment.min' => 'Komentar minimal 10 karakter',
        ]);

        $booking = Booking::findOrFail($request->booking_id);
        if ($booking->user_id !== auth()->id()) abort(403);

        Testimonial::create([
            'user_id' => auth()->id(),
            'booking_id' => $booking->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('bookings.index')->with('success', 'Terima kasih atas ulasan Anda!');
    }
}
