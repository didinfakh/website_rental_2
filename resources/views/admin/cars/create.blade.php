@extends('layouts.admin')

@section('content')
<div class="max-w-4xl">
    <div class="mb-12">
        <a href="{{ route('admin.cars.index') }}" class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-black transition-colors mb-4 block">&larr; Kembali</a>
        <h1 class="text-3xl font-bold tracking-tight">Tambah Armada Baru</h1>
    </div>

    <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data" class="space-y-10">
        @csrf
        
        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Brand</label>
                    <input type="text" name="brand" value="{{ old('brand') }}" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-black/5 outline-none" placeholder="Contoh: Porsche">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Model</label>
                    <input type="text" name="model" value="{{ old('model') }}" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-black/5 outline-none" placeholder="Contoh: 911 Carrera S">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Tahun</label>
                    <input type="number" name="year" value="{{ old('year', date('Y')) }}" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-black/5 outline-none">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Kategori</label>
                    <select name="category" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-black/5 outline-none appearance-none">
                        <option value="sedan">Sedan</option>
                        <option value="suv">SUV</option>
                        <option value="sports">Sports</option>
                        <option value="convertible">Convertible</option>
                        <option value="supercar">Supercar</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Harga Per Hari (Rp)</label>
                    <input type="number" name="price_per_day" value="{{ old('price_per_day') }}" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-black/5 outline-none" placeholder="1000000">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Status</label>
                    <select name="status" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-black/5 outline-none appearance-none">
                        <option value="available">Tersedia</option>
                        <option value="rented">Sedang Disewa</option>
                        <option value="maintenance">Perawatan</option>
                        <option value="sold">Terjual</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Deskripsi</label>
                <textarea name="description" rows="5" class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-black/5 outline-none" placeholder="Detail spesifikasi dan keunggulan mobil...">{{ old('description') }}</textarea>
            </div>

            <div class="flex items-center gap-4">
                <input type="checkbox" name="is_featured" value="1" id="is_featured" class="h-5 w-5 rounded border-gray-300 focus:ring-black">
                <label for="is_featured" class="text-sm font-semibold">Tampilkan di Halaman Utamanya (Featured)</label>
            </div>
        </div>

        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
            <h3 class="text-sm font-bold uppercase tracking-widest text-gray-400">Upload Gambar</h3>
            <div class="border-2 border-dashed border-gray-100 rounded-2xl p-12 text-center">
                <input type="file" name="images[]" multiple class="hidden" id="car-images" accept="image/*">
                <label for="car-images" class="cursor-pointer">
                    <svg class="h-12 w-12 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    <p class="text-sm font-bold text-gray-400">Klik untuk upload beberapa gambar</p>
                    <p class="text-[10px] text-gray-300 italic mt-2">JPEG, PNG, WebP (Max. 5MB per file)</p>
                </label>
            </div>
        </div>

        <button type="submit" class="w-full bg-black text-white font-black uppercase tracking-widest py-6 rounded-2xl hover:bg-gray-800 transition-all shadow-xl shadow-black/5">SIMPAN ARMADA</button>
    </form>
</div>
@endsection
