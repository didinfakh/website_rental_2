<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Testimonial;
use App\Models\Faq;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featured_cars = Car::with('primaryImage')
            ->where('is_featured', true)
            ->where('status', 'available')
            ->take(6)
            ->get();

        $testimonials = Testimonial::with('user')->latest()->take(3)->get();
        $faqs = Faq::orderBy('sort_order')->get();

        return view('home.index', compact('featured_cars', 'testimonials', 'faqs'));
    }
}
