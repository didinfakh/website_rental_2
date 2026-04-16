@extends('layouts.app')

@section('content')
<section class="py-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
    <div class="mb-16">
        <h1 class="text-5xl font-bold tracking-tighter uppercase mb-6">Armada <span class="text-white/30">Kami</span></h1>
        <p class="text-white/50 max-w-2xl">Pilih dari koleksi mobil mewah performa tinggi kami. Gunakan filter untuk menemukan kendaraan yang sesuai dengan gaya Anda.</p>
    </div>

    <!-- Filters -->
    <div class="mb-12 bg-white/5 p-6 rounded-3xl border border-white/10 backdrop-blur-md">
        <form action="{{ route('cars.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-white/40 mb-2">Category</label>
                <select name="category" class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-white/20 outline-none appearance-none cursor-pointer">
                    <option value="">Semua Kategori</option>
                    <option value="sedan" {{ request('category') == 'sedan' ? 'selected' : '' }}>Sedan</option>
                    <option value="suv" {{ request('category') == 'suv' ? 'selected' : '' }}>SUV</option>
                    <option value="sports" {{ request('category') == 'sports' ? 'selected' : '' }}>Sports</option>
                    <option value="convertible" {{ request('category') == 'convertible' ? 'selected' : '' }}>Convertible</option>
                    <option value="supercar" {{ request('category') == 'supercar' ? 'selected' : '' }}>Supercar</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-white/40 mb-2">Cari Model</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Contoh: Porsche..." class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-white/20 outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-white/40 mb-2">Harga Maksimal (Rp)</label>
                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="10.000.000" class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-white/20 outline-none">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-white text-black font-bold text-xs uppercase tracking-widest py-3.5 rounded-xl hover:bg-gray-200 transition-all">Terapkan Filter</button>
            </div>
        </form>
    </div>

    <!-- Car Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        @forelse($cars as $car)
            <div class="group">
                <div class="relative aspect-[4/3] overflow-hidden rounded-2xl mb-6 bg-white/5">
                    <img src="{{ $car->primaryImage?->url ?? '/images/car-placeholder.jpg' }}" alt="{{ $car->brand }} {{ $car->model }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 grayscale group-hover:grayscale-0">
                    <div class="absolute top-4 left-4 bg-black/50 backdrop-blur-md px-3 py-1 rounded-full text-[10px] uppercase font-bold tracking-widest border border-white/10">
                        {{ $car->category }}
                    </div>
                </div>
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h3 class="text-xl font-bold tracking-tight">{{ $car->brand }} <span class="text-white/50 font-medium">{{ $car->model }}</span></h3>
                        <p class="text-white/40 text-sm italic">{{ $car->year }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-bold tracking-tighter text-white">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</p>
                        <p class="text-[10px] text-white/30 uppercase tracking-widest font-bold">Per Hari</p>
                    </div>
                </div>
                <div class="pt-6 border-t border-white/5 flex gap-4">
                    <a href="{{ route('cars.show', $car) }}" class="flex-grow bg-white/5 border border-white/10 text-white text-center py-3 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-white/10 transition-all">Detail</a>
                    <a href="{{ route('bookings.create', $car) }}" class="flex-grow bg-white text-black text-center py-3 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-gray-200 transition-all">Sewa Sekarang</a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center text-white/30 italic">Mobil tidak ditemukan.</div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-20">
        {{ $cars->links() }}
    </div>
</section>
@endsection
