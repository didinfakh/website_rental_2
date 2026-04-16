@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <h1 class="text-3xl font-bold tracking-tight mb-2">Manajemen Pemesanan</h1>
    <p class="text-gray-500">Pantau dan kelola status penyewaan pelanggan.</p>
</div>

<div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm mb-8">
    <form action="{{ route('admin.bookings.index') }}" method="GET" class="flex flex-wrap gap-4 items-center">
        <label class="text-xs font-bold uppercase tracking-widest text-gray-400">Filter Status:</label>
        <div class="flex gap-2">
            @foreach(['pending', 'confirmed', 'active', 'completed', 'cancelled'] as $status)
                <a href="{{ route('admin.bookings.index', ['status' => $status]) }}" 
                   @class([
                       'px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border transition-all',
                       'bg-black text-white border-black shadow-lg shadow-black/10' => request('status') === $status,
                       'bg-white text-gray-400 border-gray-100 hover:border-gray-200' => request('status') !== $status,
                   ])>
                    {{ $status }}
                </a>
            @endforeach
            @if(request('status'))
                <a href="{{ route('admin.bookings.index') }}" class="px-4 py-2 text-red-500 text-[10px] font-bold uppercase tracking-widest">&times; Clear</a>
            @endif
        </div>
    </form>
</div>

<div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-400 text-[10px] uppercase tracking-[0.2em] font-bold">
                    <th class="px-8 py-4">ID</th>
                    <th class="px-8 py-4">Customer</th>
                    <th class="px-8 py-4">Armada</th>
                    <th class="px-8 py-4">Periode</th>
                    <th class="px-8 py-4">Total</th>
                    <th class="px-8 py-4">Status</th>
                    <th class="px-8 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($bookings as $booking)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-8 py-6 text-xs text-gray-400">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-8 py-6">
                            <div class="font-bold text-sm">{{ $booking->user->name }}</div>
                            <div class="text-[10px] text-gray-400 uppercase tracking-tighter">{{ $booking->user->email }}</div>
                        </td>
                        <td class="px-8 py-6 text-sm font-semibold">{{ $booking->car->brand }} {{ $booking->car->model }}</td>
                        <td class="px-8 py-6 text-sm text-gray-500">
                            {{ $booking->start_date->format('d/m/Y') }} - {{ $booking->end_date->format('d/m/Y') }}
                        </td>
                        <td class="px-8 py-6 font-bold text-sm">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td class="px-8 py-6">
                            <span @class([
                                'px-2.5 py-1 text-[10px] font-black uppercase tracking-widest rounded-full',
                                'bg-yellow-100 text-yellow-700' => $booking->status === 'pending',
                                'bg-green-100 text-green-700' => in_array($booking->status, ['confirmed', 'active', 'completed']),
                                'bg-red-100 text-red-700' => $booking->status === 'cancelled',
                            ])>
                                {{ $booking->status }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="text-blue-600 hover:text-blue-800 text-xs font-bold uppercase tracking-widest">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-8">
    {{ $bookings->links() }}
</div>
@endsection
