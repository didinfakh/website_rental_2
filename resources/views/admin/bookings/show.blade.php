@extends('layouts.admin')

@section('content')
<div class="max-w-4xl">
    <div class="mb-12">
        <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-black transition-colors mb-4 block">&larr; Kembali</a>
        <h1 class="text-3xl font-bold tracking-tight">Detail Pemesanan <span class="text-gray-300">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span></h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
        <div class="md:col-span-2 space-y-8">
            <!-- Order Details -->
            <div class="bg-white p-10 rounded-3xl border border-gray-100 shadow-sm space-y-10">
                <div class="grid grid-cols-2 gap-8">
                    <div>
                        <p class="text-[10px] uppercase tracking-widest font-bold text-gray-400 mb-2">Periode Rental</p>
                        <p class="text-sm font-bold text-gray-800">{{ $booking->start_date->format('d F Y') }} &mdash; {{ $booking->end_date->format('d F Y') }}</p>
                        <p class="text-[10px] text-gray-400 italic">Durasi: {{ $booking->rental_days }} Hari</p>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase tracking-widest font-bold text-gray-400 mb-2">Total Harga</p>
                        <p class="text-2xl font-black text-black">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase tracking-widest font-bold text-gray-400 mb-2">Status Saat Ini</p>
                        <span class="px-3 py-1 bg-black text-white text-[10px] font-black uppercase tracking-widest rounded-full">{{ $booking->status }}</span>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase tracking-widest font-bold text-gray-400 mb-2">Dipesan Pada</p>
                        <p class="text-sm text-gray-500">{{ $booking->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                @if($booking->notes)
                    <div class="pt-8 border-t border-gray-50">
                        <p class="text-[10px] uppercase tracking-widest font-bold text-gray-400 mb-4">Catatan Customer</p>
                        <div class="bg-gray-50 p-6 rounded-2xl italic text-gray-600 text-sm leading-relaxed">
                            "{{ $booking->notes }}"
                        </div>
                    </div>
                @endif
            </div>

            <!-- Actions -->
            @if(in_array($booking->status, ['pending', 'confirmed', 'active']))
                <div class="bg-gray-50 p-8 rounded-3xl border border-gray-100 flex flex-wrap gap-4 items-center">
                    <p class="text-[10px] uppercase tracking-widest font-bold text-gray-400 w-full mb-2">Tindakan Admin</p>
                    @if($booking->status === 'pending')
                        <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-black text-white px-8 py-3 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-gray-800 transition-all">Konfirmasi Pesanan</button>
                        </form>
                    @endif
                    
                    @if(in_array($booking->status, ['confirmed', 'active']))
                        <form action="{{ route('admin.bookings.complete', $booking) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-green-700 transition-all">Selesaikan Rental</button>
                        </form>
                    @endif

                    @if(in_array($booking->status, ['pending', 'confirmed']))
                        <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                            @csrf
                            <button type="submit" class="text-red-500 border border-red-100 px-8 py-3 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-red-50 transition-all">Batalkan</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-8">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <p class="text-[10px] uppercase tracking-widest font-bold text-gray-400 mb-6">Informasi Customer</p>
                <div class="flex items-center gap-4 mb-6">
                    <div class="h-12 w-12 rounded-full bg-gray-100 flex items-center justify-center font-bold text-sm">{{ strtoupper(substr($booking->user->name, 0, 1)) }}</div>
                    <div>
                        <h4 class="font-bold text-sm">{{ $booking->user->name }}</h4>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest">{{ $booking->user->email }}</p>
                    </div>
                </div>
                <a href="{{ route('admin.customers.show', $booking->user) }}" class="block text-center py-3 border border-gray-100 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-gray-50 transition-all">Profil Lengkap</a>
            </div>

            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <p class="text-[10px] uppercase tracking-widest font-bold text-gray-400 mb-6">Informasi Armada</p>
                <img src="{{ $booking->car->primaryImage?->url ?? '/images/car-placeholder.jpg' }}" class="w-full aspect-[4/3] object-cover rounded-xl mb-6 grayscale opacity-80">
                <h4 class="font-bold text-sm mb-2">{{ $booking->car->brand }} {{ $booking->car->model }}</h4>
                <div class="flex justify-between items-center text-[10px] uppercase tracking-widest font-bold text-gray-400">
                    <span>{{ $booking->car->category }}</span>
                    <span>{{ $booking->car->year }}</span>
                </div>
                <a href="{{ route('admin.cars.edit', $booking->car) }}" class="block text-center py-3 border border-gray-100 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-gray-50 mt-6">Edit Armada</a>
            </div>
        </div>
    </div>
</div>
@endsection
