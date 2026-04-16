@extends('layouts.app')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
        <!-- Gallery -->
        <div x-data="{ activeImage: '{{ $car->primaryImage?->url ?? '/images/car-placeholder.jpg' }}' }" class="space-y-6">
            <div class="aspect-video relative overflow-hidden rounded-3xl bg-white/5">
                <img :src="activeImage" alt="{{ $car->brand }} {{ $car->model }}" class="w-full h-full object-cover transition-opacity duration-500">
            </div>
            <div class="flex gap-4 overflow-x-auto pb-2 scrollbar-hide">
                @foreach($car->images as $image)
                    <button @click="activeImage = '{{ $image->url }}'" :class="activeImage === '{{ $image->url }}' ? 'border-white' : 'border-transparent opacity-50 hover:opacity-100'" class="flex-shrink-0 w-32 aspect-video relative overflow-hidden rounded-xl border-2 transition-all">
                        <img src="{{ $image->url }}" class="w-full h-full object-cover">
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Details -->
        <div class="space-y-10">
            <div>
                <div class="flex items-center gap-4 mb-6">
                    <span class="bg-white/10 border border-white/10 px-4 py-1 rounded-full text-[10px] uppercase font-bold tracking-widest">{{ $car->category }}</span>
                    @if($car->isAvailable())
                        <span class="text-green-500 text-[10px] uppercase font-bold tracking-widest flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span> Tersedia</span>
                    @else
                        <span class="text-red-500 text-[10px] uppercase font-bold tracking-widest">{{ $car->status }}</span>
                    @endif
                </div>
                <h1 class="text-6xl font-black tracking-tighter mb-2">{{ $car->brand }} <span class="text-white/40 font-light">{{ $car->model }}</span></h1>
                <p class="text-white/30 text-lg italic tracking-wider">{{ $car->year }}</p>
            </div>

            <div class="bg-white/5 border border-white/10 p-8 rounded-3xl backdrop-blur-md">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-[10px] text-white/30 uppercase tracking-[0.2em] font-bold mb-1">Harga Rental</p>
                        <p class="text-4xl font-black tracking-tighter">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}<span class="text-lg text-white/30 font-medium tracking-normal"> / Hari</span></p>
                    </div>
                    @if($car->isAvailable())
                        <a href="{{ route('bookings.create', $car) }}" class="bg-white text-black px-12 py-5 rounded-2xl text-sm font-black uppercase tracking-widest hover:bg-gray-200 transition-all shadow-xl shadow-white/5">Sewa Sekarang</a>
                    @else
                        <button disabled class="bg-white/10 text-white/30 px-12 py-5 rounded-2xl text-sm font-black uppercase tracking-widest cursor-not-allowed border border-white/5">Tidak Tersedia</button>
                    @endif
                </div>
            </div>

            <div class="prose prose-invert max-w-none">
                <h3 class="text-xs font-bold uppercase tracking-[0.3em] text-white/40 mb-6">Deskripsi Kendaraan</h3>
                <p class="text-white/60 leading-relaxed font-light text-lg">{{ $car->description ?? 'Tidak ada deskripsi tersedia untuk kendaraan ini.' }}</p>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="p-6 bg-white/5 border border-white/10 rounded-2xl">
                    <p class="text-[10px] text-white/30 uppercase tracking-widest font-bold mb-4">Specs</p>
                    <div class="flex items-center gap-3">
                        <svg class="h-5 w-5 text-white/40" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        <span class="text-sm font-medium">Automatic Transmission</span>
                    </div>
                </div>
                <div class="p-6 bg-white/5 border border-white/10 rounded-2xl">
                    <p class="text-[10px] text-white/30 uppercase tracking-widest font-bold mb-4">Fuel</p>
                    <div class="flex items-center gap-3">
                        <svg class="h-5 w-5 text-white/40" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.675.298a6 6 0 01-3.974.223l-2.459-.492a2 2 0 01-1.011-.539" /></svg>
                        <span class="text-sm font-medium">High Octane / Electric</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
