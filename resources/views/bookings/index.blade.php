@extends('layouts.app')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="mb-16 text-center">
        <h1 class="text-5xl font-extrabold tracking-tighter uppercase mb-4">Riwayat <span class="text-white/30">Pemesanan</span></h1>
        <p class="text-white/50">Kelola pemesanan armada mewah Anda di satu tempat.</p>
    </div>

    <div class="space-y-6">
        @forelse($bookings as $booking)
            <div class="bg-white/5 border border-white/10 rounded-3xl p-8 flex flex-col md:flex-row gap-8 items-center group transition-all hover:border-white/20">
                <div class="w-full md:w-64 aspect-video rounded-2xl overflow-hidden bg-black flex-shrink-0">
                    <img src="{{ $booking->car->primaryImage?->url ?? '/images/car-placeholder.jpg' }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-opacity">
                </div>
                
                <div class="flex-grow space-y-2">
                    <div class="flex items-center gap-3">
                        <span @class([
                            'px-3 py-1 rounded-full text-[10px] uppercase font-bold tracking-widest border',
                            'bg-yellow-500/10 border-yellow-500/20 text-yellow-500' => $booking->status === 'pending',
                            'bg-green-500/10 border-green-500/20 text-green-500' => in_array($booking->status, ['confirmed', 'active', 'completed']),
                            'bg-white/5 border-white/10 text-white/30' => $booking->status === 'cancelled',
                        ])>
                            {{ strtoupper($booking->status) }}
                        </span>
                        <span class="text-white/30 text-[10px] uppercase font-bold tracking-widest">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <h3 class="text-2xl font-bold tracking-tight">{{ $booking->car->brand }} <span class="text-white/50 font-light">{{ $booking->car->model }}</span></h3>
                    <p class="text-white/40 text-sm italic">{{ $booking->start_date->format('d M Y') }} &mdash; {{ $booking->end_date->format('d M Y') }} ({{ $booking->rental_days }} Hari)</p>
                </div>

                <div class="text-right w-full md:w-auto">
                    <p class="text-2xl font-black tracking-tighter mb-4">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                    <div class="flex gap-3 justify-end">
                        <a href="{{ route('bookings.show', $booking) }}" class="px-6 py-2.5 bg-white/5 border border-white/10 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-white/10 transition-all">Detail</a>
                        @if($booking->isCancellable())
                            <form action="{{ route('bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                                @csrf
                                <button type="submit" class="px-6 py-2.5 bg-red-600/10 border border-red-600/20 text-red-500 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-red-600/20 transition-all">Batal</button>
                            </form>
                        @endif
                        @if($booking->status === 'completed' && !$booking->testimonial)
                            <a href="{{ route('testimonials.create', $booking) }}" class="px-6 py-2.5 bg-white text-black rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-gray-200 transition-all">Beri Ulasan</a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white/5 rounded-3xl p-20 text-center border border-white/5 border-dashed">
                <p class="text-white/30 italic mb-10 text-lg">Anda belum memiliki riwayat pemesanan.</p>
                <a href="{{ route('cars.index') }}" class="bg-white text-black px-12 py-4 rounded-full text-sm font-bold uppercase tracking-widest hover:bg-gray-200 transition-all">Sewa Sekarang</a>
            </div>
        @endforelse
    </div>

    <div class="mt-12">
        {{ $bookings->links() }}
    </div>
</section>
@endsection
