@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <h1 class="text-3xl font-bold tracking-tight mb-2">Daftar Pelanggan</h1>
    <p class="text-gray-500">Pantau aktivitas dan status akun seluruh pelanggan Dream Drive.</p>
</div>

<div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-400 text-[10px] uppercase tracking-[0.2em] font-bold">
                    <th class="px-8 py-4">Customer</th>
                    <th class="px-8 py-4">Status</th>
                    <th class="px-8 py-4">Lama Bergabung</th>
                    <th class="px-8 py-4">Pemesanan</th>
                    <th class="px-8 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($customers as $customer)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center font-bold text-xs">{{ strtoupper(substr($customer->name, 0, 1)) }}</div>
                                <div>
                                    <div class="font-bold text-sm">{{ $customer->name }}</div>
                                    <div class="text-[10px] text-gray-400 uppercase tracking-widest">{{ $customer->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span @class([
                                'px-2.5 py-1 text-[10px] font-black uppercase tracking-widest rounded-full',
                                'bg-green-50 text-green-600' => $customer->status === 'active',
                                'bg-red-50 text-red-600' => $customer->status === 'inactive',
                            ])>
                                {{ $customer->status }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-sm text-gray-500">
                            {{ $customer->created_at->diffForHumans() }}
                        </td>
                        <td class="px-8 py-6 text-sm font-bold">
                            {{ $customer->bookings()->count() }}
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex gap-4">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="text-blue-600 hover:text-blue-800 text-xs font-bold uppercase tracking-widest">Detail</a>
                                @if($customer->status === 'active')
                                    <form action="{{ route('admin.customers.deactivate', $customer) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-bold uppercase tracking-widest">Nonaktifkan</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.customers.activate', $customer) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-700 text-xs font-bold uppercase tracking-widest">Aktifkan</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-8">
    {{ $customers->links() }}
</div>
@endsection
