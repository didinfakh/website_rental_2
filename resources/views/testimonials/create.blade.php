@extends('layouts.app')

@section('content')
<section class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="max-w-md mx-auto bg-white/5 p-10 rounded-[3rem] border border-white/10 backdrop-blur-xl">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-black tracking-tighter uppercase mb-4">Ulasan <span class="text-white/30">Pengalaman</span></h2>
            <p class="text-white/50 text-sm">Bagikan pengalaman berkendara Anda dengan {{ $booking->car->brand }} {{ $booking->car->model }}.</p>
        </div>

        <form action="{{ route('testimonials.store') }}" method="POST" class="space-y-8" x-data="{ rating: 5 }">
            @csrf
            <input type="hidden" name="booking_id" value="{{ $booking->id }}">
            
            <div class="space-y-2">
                <label class="block text-[10px] font-bold uppercase tracking-widest text-white/40 mb-3 text-center">Penilaian</label>
                <div class="flex justify-center gap-4">
                    @for($i = 1; $i <= 5; $i++)
                        <button type="button" @click="rating = {{ $i }}" class="focus:outline-none transition-transform hover:scale-125">
                            <svg class="h-8 w-8 transition-colors" :class="rating >= {{ $i }} ? 'text-yellow-500 fill-current' : 'text-white/10'" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        </button>
                    @endfor
                </div>
                <input type="hidden" name="rating" :value="rating">
            </div>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-white/40 mb-3">Komentar</label>
                <textarea name="comment" rows="6" required class="w-full bg-black/50 border border-white/10 rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-white/20 outline-none text-white placeholder-white/10 italic" placeholder="Ceritakan pengalaman Anda secara singkat..."></textarea>
                <p class="text-[9px] text-white/20 mt-2 italic">* Minimal 10 karakter</p>
            </div>

            <button type="submit" class="w-full bg-white text-black font-black uppercase tracking-widest py-6 rounded-2xl hover:bg-gray-200 transition-all shadow-xl shadow-white/5">KIRIM ULASAN</button>
        </form>
    </div>
</section>
@endsection
