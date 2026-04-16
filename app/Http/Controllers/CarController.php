<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        // Property 1: Only available cars
        $query = Car::with('primaryImage')->where('status', 'available');

        // Property 2: Filter consistency
        if ($request->category) {
            $query->where('category', $request->category);
        }

        if ($request->brand) {
            $query->where('brand', 'like', '%' . $request->brand . '%');
        }

        if ($request->min_price) {
            $query->where('price_per_day', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('price_per_day', '<=', $request->max_price);
        }

        if ($request->q) {
            $query->where(function ($q) use ($request) {
                $q->where('brand', 'like', '%' . $request->q . '%')
                  ->orWhere('model', 'like', '%' . $request->q . '%');
            });
        }

        // Property 17: Pagination 12 items
        $cars = $query->latest()->paginate(12);

        return view('cars.index', compact('cars'));
    }

    public function show(Car $car)
    {
        // Property 4: Detailed info
        $car->load('images');
        return view('cars.show', compact('car'));
    }
}
