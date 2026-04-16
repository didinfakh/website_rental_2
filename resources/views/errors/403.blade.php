@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-black flex items-center justify-center p-4">
    <div class="text-center">
        <h1 class="text-9xl font-black text-white/5 tracking-tighter absolute inset-0 flex items-center justify-center -z-10 pointer-events-none">403</h1>
        <h2 class="text-4xl font-bold tracking-tight text-white mb-6 uppercase">Akses <span class="text-white/30">Dibatasi</span></h2>
        <p class="text-white/50 mb-12 max-w-sm mx-auto leading-relaxed">Anda tidak memiliki izin yang cukup untuk mengakses halaman ini. Ini adalah area eksklusif.</p>
        <a href="{{ route('home') }}" class="bg-white text-black px-12 py-4 rounded-full text-xs font-bold uppercase tracking-widest hover:bg-gray-200 transition-all">Kembali ke Beranda</a>
    </div>
</div>
@endsection
