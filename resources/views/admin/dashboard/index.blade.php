@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <h1 class="text-3xl font-bold tracking-tight mb-2">Ringkasan Statistik</h1>
    <p class="text-gray-500">Pantau performa platform Dream Drive secara real-time.</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
    <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-6">
        <div class="h-14 w-14 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" /></svg>
        </div>
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Total Armada</p>
            <p class="text-2xl font-black">{{ $stats['total_cars'] }}</p>
        </div>
    </div>
    <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-6">
        <div class="h-14 w-14 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
        </div>
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Booking Aktif</p>
            <p class="text-2xl font-black">{{ $stats['active_bookings'] }}</p>
        </div>
    </div>
    <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-6">
        <div class="h-14 w-14 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
        </div>
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Pelanggan</p>
            <p class="text-2xl font-black">{{ $stats['total_customers'] }}</p>
        </div>
    </div>
    <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-6">
        <div class="h-14 w-14 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center">
            <span class="text-lg font-bold">Rp</span>
        </div>
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Pendapatan</p>
            <p class="text-2xl font-black">{{ number_format($stats['total_revenue'] / 1000000, 1) }}jt</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-8 border-b border-gray-100 flex justify-between items-center">
        <h2 class="text-xl font-bold tracking-tight">Booking Terbaru</h2>
        <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold uppercase tracking-widest text-blue-600 hover:text-blue-700">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-400 text-[10px] uppercase tracking-[0.2em] font-bold">
                    <th class="px-8 py-4">Customer</th>
                    <th class="px-8 py-4">Mobil</th>
                    <th class="px-8 py-4">Periode</th>
                    <th class="px-8 py-4">Total</th>
                    <th class="px-8 py-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($recent_bookings as $booking)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-8 py-6">
                            <div class="font-bold text-sm">{{ $booking->user->name }}</div>
                            <div class="text-[10px] text-gray-400 uppercase tracking-tighter">{{ $booking->user->email }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="font-semibold text-sm">{{ $booking->car->brand }} {{ $booking->car->model }}</div>
                        </td>
                        <td class="px-8 py-6 text-sm text-gray-500">
                            {{ $booking->start_date->format('d/m/Y') }} - {{ $booking->end_date->format('d/m/Y') }}
                        </td>
                        <td class="px-8 py-6 font-bold text-sm">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-2.5 py-1 text-[10px] font-black uppercase tracking-widest rounded-full 
                                {{ $booking->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                                {{ $booking->status }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
