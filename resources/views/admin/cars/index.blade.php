@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-end mb-12">
    <div>
        <h1 class="text-3xl font-bold tracking-tight mb-2">Manajemen Armada</h1>
        <p class="text-gray-500">Kelola seluruh koleksi mobil mewah di Dream Drive.</p>
    </div>
    <a href="{{ route('admin.cars.create') }}" class="bg-black text-white px-8 py-3.5 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-gray-800 transition-all flex items-center gap-2">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
        Tambah Mobil
    </a>
</div>

<div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-400 text-[10px] uppercase tracking-[0.2em] font-bold">
                    <th class="px-8 py-4">Mobil</th>
                    <th class="px-8 py-4">Kategori</th>
                    <th class="px-8 py-4">Harga / Hari</th>
                    <th class="px-8 py-4">Status</th>
                    <th class="px-8 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($cars as $car)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <img src="{{ $car->primaryImage?->url ?? '/images/car-placeholder.jpg' }}" class="h-12 w-20 object-cover rounded-lg bg-gray-100 grayscale">
                                <div>
                                    <div class="font-bold text-sm">{{ $car->brand }} {{ $car->model }}</div>
                                    <div class="text-[10px] text-gray-400 uppercase tracking-widest">{{ $car->year }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="text-xs font-semibold px-2 py-1 bg-gray-100 rounded-md uppercase tracking-wider">{{ $car->category }}</span>
                        </td>
                        <td class="px-8 py-6 font-bold text-sm">
                            Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                        </td>
                        <td class="px-8 py-6">
                            <span @class([
                                'px-2.5 py-1 text-[10px] font-black uppercase tracking-widest rounded-full',
                                'bg-green-100 text-green-700' => $car->status === 'available',
                                'bg-blue-100 text-blue-700' => $car->status === 'rented',
                                'bg-orange-100 text-orange-700' => $car->status === 'maintenance',
                                'bg-red-100 text-red-700' => $car->status === 'sold',
                            ])>
                                {{ $car->status }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex gap-4">
                                <a href="{{ route('admin.cars.edit', $car) }}" class="text-blue-600 hover:text-blue-800 text-xs font-bold uppercase">Edit</a>
                                <form action="{{ route('admin.cars.destroy', $car) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mobil ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-bold uppercase">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-8">
    {{ $cars->links() }}
</div>
@endsection
