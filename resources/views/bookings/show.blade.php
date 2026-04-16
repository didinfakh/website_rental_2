@extends('layouts.app')

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="bg-white/5 border border-white/10 rounded-[3rem] p-12 lg:p-20 relative overflow-hidden backdrop-blur-xl">
        <!-- Decoration -->
        <div class="absolute -top-24 -right-24 h-64 w-64 bg-white/5 rounded-full blur-3xl"></div>
        
        <div class="relative z-10 text-center mb-16">
            <div class="inline-flex items-center gap-3 px-4 py-2 bg-green-500/10 border border-green-500/20 rounded-full text-green-500 text-[10px] uppercase font-bold tracking-[0.2em] mb-8">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                Pemesanan Berhasil
            </div>
            <h1 class="text-4xl font-black tracking-tighter uppercase leading-tight mb-4">Terima Kasih, <br> <span class="text-white/40 italic font-light">{{ auth()->user()->name }}</span></h1>
            <p class="text-white/50 max-w-md mx-auto">Pesanan Anda telah kami terima dan sedang diproses oleh admin kami. Segera setelah dikonfirmasi, Anda akan menerima pembaruan status.</p>
        </div>

        <div class="space-y-8 border-t border-white/10 pt-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div>
                    <p class="text-[10px] uppercase tracking-widest font-bold text-white/30 mb-2">Order ID</p>
                    <p class="text-sm font-bold tracking-tight text-white">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-widest font-bold text-white/30 mb-2">Status</p>
                    <p class="text-sm font-bold tracking-tight text-yellow-500">{{ strtoupper($booking->status) }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-widest font-bold text-white/30 mb-2">Tanggal</p>
                    <p class="text-sm font-bold tracking-tight text-white">{{ $booking->created_at->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-widest font-bold text-white/30 mb-2">Total Harga</p>
                    <p class="text-sm font-bold tracking-tight text-white">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="bg-black/40 border border-white/5 p-8 rounded-3xl flex flex-col md:flex-row gap-8 items-center">
                <div class="w-full md:w-48 aspect-[4/3] rounded-2xl overflow-hidden grayscale opacity-60">
                    <img src="{{ $booking->car->primaryImage?->url ?? '/images/car-placeholder.jpg' }}" class="w-full h-full object-cover">
                </div>
                <div>
                    <p class="text-[10px] text-white/30 uppercase tracking-widest font-bold mb-1">{{ $booking->car->category }}</p>
                    <h3 class="text-2xl font-bold tracking-tighter mb-4">{{ $booking->car->brand }} {{ $booking->car->model }}</h3>
                    <div class="flex flex-wrap gap-4 text-xs italic text-white/60">
                        <span>{{ $booking->start_date->format('d M Y') }}</span>
                        <span>&mdash;</span>
                        <span>{{ $booking->end_date->format('d M Y') }}</span>
                        <span>({{ $booking->rental_days }} Hari)</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-16 flex flex-wrap gap-6 justify-center">
            <a href="{{ route('bookings.index') }}" class="text-sm font-bold uppercase tracking-widest text-white/50 hover:text-white transition-colors">Lihat Semua Pesanan</a>
            <a href="{{ route('cars.index') }}" class="text-sm font-bold uppercase tracking-widest border border-white/20 px-10 py-4 rounded-full hover:bg-white/5 transition-all">Sewa Mobil Lain</a>
        </div>
    </div>
</section>
@endsection
