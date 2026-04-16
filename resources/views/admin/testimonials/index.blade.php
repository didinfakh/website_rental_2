@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <h1 class="text-3xl font-bold tracking-tight mb-2">Kelola Testimonial</h1>
    <p class="text-gray-500">Moderasi ulasan dan pengalaman yang dibagikan oleh pelanggan.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @foreach($testimonials as $testimonial)
        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start mb-6">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center font-bold text-xs">{{ strtoupper(substr($testimonial->user->name, 0, 1)) }}</div>
                        <div>
                            <h4 class="font-bold text-sm">{{ $testimonial->user->name }}</h4>
                            <p class="text-[9px] text-gray-400 uppercase tracking-widest">{{ $testimonial->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                    <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Hapus testimonial ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-gray-300 hover:text-red-500 transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </form>
                </div>
                
                <div class="flex gap-1 text-yellow-500 mb-4">
                    @for($i = 0; $i < $testimonial->rating; $i++)
                        <svg class="h-3 w-3 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                    @endfor
                </div>

                <p class="text-gray-600 text-sm leading-relaxed mb-8 italic">"{{ $testimonial->comment }}"</p>
            </div>

            <div class="pt-6 border-t border-gray-50 flex items-center justify-between">
                <div class="flex flex-col">
                    <span class="text-[9px] text-gray-400 uppercase tracking-widest font-bold mb-1">Armada:</span>
                    <span class="text-xs font-bold text-gray-800">{{ $testimonial->booking->car->brand }} {{ $testimonial->booking->car->model }}</span>
                </div>
                <a href="{{ route('admin.bookings.show', $testimonial->booking) }}" class="text-[10px] text-blue-600 font-bold uppercase tracking-widest hover:underline">Lihat Booking</a>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-12">
    {{ $testimonials->links() }}
</div>
@endsection
