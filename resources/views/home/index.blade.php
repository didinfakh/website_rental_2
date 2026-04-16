@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative h-[90vh] flex items-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-r from-black via-black/40 to-transparent z-10"></div>
        <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" class="w-full h-full object-cover grayscale opacity-60" alt="Hero Car">
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
        <div class="max-w-2xl" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 100)">
            <h1 x-show="loaded" x-transition:enter="transition ease-out duration-1000" x-transition:enter-start="opacity-0 translate-y-8" class="text-5xl md:text-8xl font-black tracking-tighter leading-none mb-6">
                ELEGANCE <br> <span class="text-white/40 italic font-light">IN MOTION.</span>
            </h1>
            <p x-show="loaded" x-transition:enter="transition ease-out duration-1000 delay-300" x-transition:enter-start="opacity-0 translate-y-8" class="text-lg text-white/60 mb-10 leading-relaxed font-light">
                Rasakan kemewahan tiada tara dengan koleksi mobil premium kami. Dari supercar hingga sedan mewah, kami menyediakan pengalaman berkendara terbaik untuk Anda.
            </p>
            <div x-show="loaded" x-transition:enter="transition ease-out duration-1000 delay-500" x-transition:enter-start="opacity-0 translate-y-8" class="flex flex-wrap gap-4">
                <a href="{{ route('cars.index') }}" class="bg-white text-black px-10 py-4 rounded-full text-sm font-bold hover:bg-gray-200 transition-all uppercase tracking-widest shadow-2xl shadow-white/5">
                    Jelajahi Armada
                </a>
                <a href="#about" class="border border-white/20 text-white px-10 py-4 rounded-full text-sm font-bold hover:bg-white/5 transition-all uppercase tracking-widest">
                    Tentang Kami
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Cars -->
<section class="py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
        <div>
            <h2 class="text-4xl font-bold tracking-tighter mb-4 uppercase">Armada <span class="text-white/30">Pilihan</span></h2>
            <p class="text-white/50 max-w-lg">Koleksi mobil mewah terkurasi untuk memenuhi standar kenyamanan dan gaya hidup eksklusif Anda.</p>
        </div>
        <a href="{{ route('cars.index') }}" class="text-sm font-bold uppercase tracking-widest border-b border-white/20 pb-2 hover:border-white transition-all text-white/70 hover:text-white">Lihat Semua Mobil &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        @foreach($featured_cars as $car)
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
        @endforeach
    </div>
</section>

<!-- FAQs -->
<section class="py-24 bg-white/5 rounded-[3rem] mx-4 sm:mx-6 lg:mx-8 mb-24 px-6 lg:px-24">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-4xl font-bold tracking-tighter mb-16 uppercase text-center">Informasi <span class="text-white/30">Bantuan</span></h2>
        
        <div class="space-y-6" x-data="{ activeFaq: null }">
            @foreach($faqs as $faq)
                <div class="border border-white/10 rounded-2xl overflow-hidden transition-all duration-300" :class="activeFaq === {{ $loop->index }} ? 'bg-white/5 border-white/20' : ''">
                    <button @click="activeFaq = (activeFaq === {{ $loop->index }} ? null : {{ $loop->index }})" class="w-full px-8 py-6 text-left flex justify-between items-center group">
                        <span class="text-lg font-bold tracking-tight group-hover:text-white transition-colors" :class="activeFaq === {{ $loop->index }} ? 'text-white' : 'text-white/60'">{{ $faq->question }}</span>
                        <svg class="h-5 w-5 transition-transform duration-300" :class="activeFaq === {{ $loop->index }} ? 'rotate-180 text-white' : 'text-white/30'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="activeFaq === {{ $loop->index }}" x-collapse class="px-8 pb-8">
                        <p class="text-white/50 leading-relaxed">{{ $faq->answer }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="text-center text-4xl font-bold tracking-tighter mb-20 uppercase">Pengalaman <span class="text-white/30">Mereka</span></h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($testimonials as $testimonial)
            <div class="p-8 bg-white/5 rounded-3xl border border-white/10 relative overflow-hidden group">
                <div class="text-yellow-500 mb-6 flex">
                    @for($i = 0; $i < $testimonial->rating; $i++)
                        <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                    @endfor
                </div>
                <p class="text-white/70 italic text-sm mb-8 leading-loose font-light">"{{ $testimonial->comment }}"</p>
                <div class="flex items-center gap-4">
                    <div class="h-12 w-12 rounded-full bg-white/10 flex items-center justify-center font-bold text-sm">
                        {{ strtoupper(substr($testimonial->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <h4 class="font-bold text-sm">{{ $testimonial->user->name }}</h4>
                        <p class="text-[10px] text-white/30 uppercase tracking-widest">Customer</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
