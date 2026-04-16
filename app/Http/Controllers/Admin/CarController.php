<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::with('primaryImage')->latest()->paginate(10);
        return view('admin.cars.index', compact('cars'));
    }

    public function create()
    {
        return view('admin.cars.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'category' => 'required|string|in:sedan,suv,sports,convertible,supercar',
            'price_per_day' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'required|string|in:available,rented,maintenance,sold',
            'images.*' => 'nullable|image|mimes:jpeg,png,webp|max:5120', // Property 19
        ]);

        DB::transaction(function () use ($request) {
            $car = Car::create($request->only([
                'brand', 'model', 'year', 'category', 'price_per_day', 'description', 'status'
            ]) + ['is_featured' => $request->has('is_featured')]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('cars', 'public');
                    CarImage::create([
                        'car_id' => $car->id,
                        'image_path' => $path,
                        'is_primary' => $index === 0, // Set first image as primary by default
                    ]);
                }
            }
        });

        return redirect()->route('admin.cars.index')->with('success', 'Mobil berhasil ditambahkan');
    }

    public function edit(Car $car)
    {
        $car->load('images');
        return view('admin.cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        $request->validate([
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'category' => 'required|string|in:sedan,suv,sports,convertible,supercar',
            'price_per_day' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'required|string|in:available,rented,maintenance,sold',
            'images.*' => 'nullable|image|mimes:jpeg,png,webp|max:5120',
        ]);

        DB::transaction(function () use ($request, $car) {
            $car->update($request->only([
                'brand', 'model', 'year', 'category', 'price_per_day', 'description', 'status'
            ]) + ['is_featured' => $request->has('is_featured')]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('cars', 'public');
                    CarImage::create([
                        'car_id' => $car->id,
                        'image_path' => $path,
                        'is_primary' => false,
                    ]);
                }
            }
        });

        return redirect()->route('admin.cars.index')->with('success', 'Mobil berhasil diperbarui');
    }

    public function destroy(Car $car)
    {
        // Property 8/6.18: Check for active bookings before delete
        if ($car->bookings()->whereIn('status', ['confirmed', 'active'])->exists()) {
            return back()->withErrors(['error' => 'Mobil tidak dapat dihapus karena memiliki booking aktif']);
        }

        $car->delete(); // Soft delete (Property 12/Requirement 62)
        return redirect()->route('admin.cars.index')->with('success', 'Mobil berhasil dihapus');
    }

    public function setPrimaryImage(Car $car, CarImage $image)
    {
        // Property 14: Exclusive primary image
        DB::transaction(function () use ($car, $image) {
            $car->images()->update(['is_primary' => false]);
            $image->update(['is_primary' => true]);
        });

        return back()->with('success', 'Gambar utama berhasil diatur');
    }

    public function deleteImage(CarImage $image)
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        return back()->with('success', 'Gambar berhasil dihapus');
    }
}
