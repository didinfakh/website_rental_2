@extends('layouts.admin')

@section('content')
<div class="max-w-5xl">
    <div class="mb-12">
        <a href="{{ route('admin.cars.index') }}" class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-black transition-colors mb-4 block">&larr; Kembali</a>
        <h1 class="text-3xl font-bold tracking-tight">Perbarui Armada</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <div class="lg:col-span-2">
            <form action="{{ route('admin.cars.update', $car) }}" method="POST" enctype="multipart/form-data" class="space-y-10">
                @csrf
                @method('PUT')
                
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Brand</label>
                            <input type="text" name="brand" value="{{ old('brand', $car->brand) }}" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-black/5 outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Model</label>
                            <input type="text" name="model" value="{{ old('model', $car->model) }}" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-black/5 outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Tahun</label>
                            <input type="number" name="year" value="{{ old('year', $car->year) }}" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-black/5 outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Kategori</label>
                            <select name="category" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-black/5 outline-none">
                                <option value="sedan" {{ $car->category === 'sedan' ? 'selected' : '' }}>Sedan</option>
                                <option value="suv" {{ $car->category === 'suv' ? 'selected' : '' }}>SUV</option>
                                <option value="sports" {{ $car->category === 'sports' ? 'selected' : '' }}>Sports</option>
                                <option value="convertible" {{ $car->category === 'convertible' ? 'selected' : '' }}>Convertible</option>
                                <option value="supercar" {{ $car->category === 'supercar' ? 'selected' : '' }}>Supercar</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Harga Per Hari (Rp)</label>
                            <input type="number" name="price_per_day" value="{{ old('price_per_day', $car->price_per_day) }}" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-black/5 outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Status</label>
                            <select name="status" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-black/5 outline-none">
                                <option value="available" {{ $car->status === 'available' ? 'selected' : '' }}>Tersedia</option>
                                <option value="rented" {{ $car->status === 'rented' ? 'selected' : '' }}>Sedang Disewa</option>
                                <option value="maintenance" {{ $car->status === 'maintenance' ? 'selected' : '' }}>Perawatan</option>
                                <option value="sold" {{ $car->status === 'sold' ? 'selected' : '' }}>Terjual</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Deskripsi</label>
                        <textarea name="description" rows="5" class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-black/5 outline-none">{{ old('description', $car->description) }}</textarea>
                    </div>

                    <div class="flex items-center gap-4">
                        <input type="checkbox" name="is_featured" value="1" id="is_featured" {{ $car->is_featured ? 'checked' : '' }} class="h-5 w-5 rounded border-gray-300 focus:ring-black">
                        <label for="is_featured" class="text-sm font-semibold">Tampilkan di Halaman Utamanya (Featured)</label>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                    <h3 class="text-sm font-bold uppercase tracking-widest text-gray-400">Tambah Gambar</h3>
                    <input type="file" name="images[]" multiple class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100 shadow-sm" accept="image/*">
                </div>

                <button type="submit" class="w-full bg-black text-white font-black uppercase tracking-widest py-6 rounded-2xl hover:bg-gray-800 transition-all">PERBARUI ARMADA</button>
            </form>
        </div>

        <div class="space-y-8">
            <h3 class="text-sm font-bold uppercase tracking-widest text-gray-400">Gambar Saat Ini</h3>
            <div class="grid grid-cols-1 gap-6">
                @foreach($car->images as $image)
                    <div class="relative group aspect-video rounded-2xl overflow-hidden shadow-sm">
                        <img src="{{ $image->url }}" class="w-full h-full object-cover {{ $image->is_primary ? '' : 'grayscale opacity-60' }}">
                        @if($image->is_primary)
                            <div class="absolute top-4 left-4 bg-green-500 text-white text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full">Primary</div>
                        @else
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-4 border border-white/10 rounded-2xl">
                                <form action="{{ route('admin.cars.images.primary', [$car, $image]) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-white text-black px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-gray-200">Set Primary</button>
                                </form>
                                <form action="{{ route('admin.cars.images.delete', $image) }}" method="POST" onsubmit="return confirm('Hapus gambar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-white hover:text-red-400 transition-colors uppercase font-bold text-xs tracking-widest">Delete</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
