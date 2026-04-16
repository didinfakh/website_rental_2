@extends('layouts.admin')

@section('content')
<div class="max-w-5xl">
    <div class="mb-12">
        <a href="{{ route('admin.customers.index') }}" class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-black transition-colors mb-4 block">&larr; Kembali</a>
        <h1 class="text-3xl font-bold tracking-tight">Detail Pelanggan: <span class="text-gray-300">{{ $user->name }}</span></h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
        <div class="md:col-span-1 space-y-8">
            <div class="bg-white p-10 rounded-3xl border border-gray-100 shadow-sm text-center">
                <div class="h-24 w-24 rounded-full bg-black text-white flex items-center justify-center text-3xl font-bold mx-auto mb-6">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h3 class="text-xl font-bold mb-1">{{ $user->name }}</h3>
                <p class="text-sm text-gray-400 mb-6">{{ $user->email }}</p>
                <div class="pt-6 border-t border-gray-50 flex justify-between items-center text-[10px] uppercase tracking-widest font-bold text-gray-400">
                    <span>Status:</span>
                    <span @class([
                        'text-green-600' => $user->status === 'active',
                        'text-red-600' => $user->status === 'inactive',
                    ])>{{ strtoupper($user->status) }}</span>
                </div>
            </div>

            @if($user->status === 'active')
                <form action="{{ route('admin.customers.deactivate', $user) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-red-50 text-red-500 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest border border-red-100 hover:bg-red-100 transition-all">Nonaktifkan Akun</button>
                </form>
            @else
                <form action="{{ route('admin.customers.activate', $user) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-green-50 text-green-600 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest border border-green-100 hover:bg-green-100 transition-all">Aktifkan Akun</button>
                </form>
            @endif
        </div>

        <div class="md:col-span-2 space-y-8">
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-gray-50">
                    <h2 class="text-lg font-bold tracking-tight">Riwayat Pemesanan</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-400 text-[10px] uppercase tracking-widest font-bold">
                                <th class="px-8 py-4">Armada</th>
                                <th class="px-8 py-4">Periode</th>
                                <th class="px-8 py-4">Total</th>
                                <th class="px-8 py-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($user->bookings as $booking)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-8 py-6 text-sm font-semibold">{{ $booking->car->brand }} {{ $booking->car->model }}</td>
                                    <td class="px-8 py-6 text-xs text-gray-500">{{ $booking->start_date->format('d/m/y') }} &mdash; {{ $booking->end_date->format('d/m/y') }}</td>
                                    <td class="px-8 py-6 text-sm font-bold italic">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                    <td class="px-8 py-6">
                                        <span class="px-2 py-0.5 bg-gray-100 text-[9px] font-black uppercase tracking-widest rounded-full">{{ $booking->status }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-10 text-center text-gray-400 italic text-sm">Belum ada pemesanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
