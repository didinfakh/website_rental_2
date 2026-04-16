<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::where('role', 'customer')->latest()->paginate(15);
        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $user)
    {
        if ($user->role !== 'customer') abort(404);
        $user->load(['bookings', 'bookings.car']);
        return view('admin.customers.show', compact('user'));
    }

    public function deactivate(User $user)
    {
        // Property 16: Deactivate customer
        $user->update(['status' => 'inactive']);
        return back()->with('success', 'Pelanggan berhasil dinonaktifkan');
    }

    public function activate(User $user)
    {
        $user->update(['status' => 'active']);
        return back()->with('success', 'Pelanggan berhasil diaktifkan');
    }
}
