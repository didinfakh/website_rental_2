@extends('layouts.app')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-5xl font-bold tracking-tighter uppercase mb-2">Konfirmasi <span class="text-white/30">Pemesanan</span></h1>
        <p class="text-white/50 mb-12">Lengkapi detail pemesanan Anda untuk kendaraan {{ $car->brand }} {{ $car->model }}.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Form -->
            <form action="{{ route('bookings.store') }}" method="POST" class="space-y-8" x-data="{
                startDate: '',
                endDate: '',
                pricePerDay: {{ $car->price_per_day }},
                get calculateDays() {
                    if (!this.startDate || !this.endDate) return 0;
                    const start = new Date(this.startDate);
                    const end = new Date(this.endDate);
                    const diffTime = Math.abs(end - start);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    return diffDays > 0 ? diffDays : 0;
                },
                get totalPrice() {
                    return this.calculateDays * this.pricePerDay;
                }
            }">
                @csrf
                <input type="hidden" name="car_id" value="{{ $car->id }}">

                <div class="space-y-6 bg-white/5 p-8 rounded-3xl border border-white/10 border-l-4 border-l-white">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-white/40 mb-3">Tanggal Mulai</label>
                        <input type="date" name="start_date" x-model="startDate" min="{{ date('Y-m-d') }}" required class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-4 text-sm focus:ring-2 focus:ring-white/20 outline-none text-white">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-white/40 mb-3">Tanggal Selesai</label>
                        <input type="date" name="end_date" x-model="endDate" :min="startDate" required class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-4 text-sm focus:ring-2 focus:ring-white/20 outline-none text-white">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-white/40 mb-3">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" rows="4" class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-4 text-sm focus:ring-2 focus:ring-white/20 outline-none text-white placeholder-white/20" placeholder="Informasi tambahan untuk admin..."></textarea>
                    </div>
                </div>

                <div class="bg-white/5 p-8 rounded-3xl border border-white/10 border-l-4 border-l-white/20">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-white/40 text-sm">Durasi Sewa</span>
                        <span class="font-bold tracking-tight" x-text="calculateDays + ' Hari'"></span>
                    </div>
                    <div class="flex justify-between items-center text-xl">
                        <span class="text-white font-bold tracking-tight">Total Estimasi</span>
                        <span class="font-black text-white" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(totalPrice)"></span>
                    </div>
                </div>

                <button type="submit" class="w-full bg-white text-black font-black uppercase tracking-widest py-6 rounded-2xl hover:bg-gray-200 transition-all shadow-2xl shadow-white/5">KONFIRMASI SEWA</button>
            </form>

            <!-- Car Summary Card -->
            <div class="space-y-6">
                <div class="rounded-3xl overflow-hidden border border-white/10 bg-white/5">
                    <img src="{{ $car->primaryImage?->url ?? '/images/car-placeholder.jpg' }}" class="w-full aspect-video object-cover grayscale">
                    <div class="p-8">
                        <p class="text-[10px] uppercase tracking-widest font-bold text-white/30 mb-2">{{ $car->category }}</p>
                        <h3 class="text-2xl font-bold tracking-tighter mb-4">{{ $car->brand }} {{ $car->model }}</h3>
                        <div class="flex items-center gap-6 text-white/50 text-xs">
                            <span class="flex items-center gap-2"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg> {{ $car->year }}</span>
                            <span class="flex items-center gap-2"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg> Automatic</span>
                        </div>
                    </div>
                </div>
                
                <div class="p-8 border border-white/5 bg-white/5 rounded-3xl italic text-white/40 text-sm">
                    "Kemewahan bukanlah sebuah pilihan, melainkan sebuah gaya hidup. Kami memastikan setiap detail perjalanan Anda adalah prioritas utama."
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
