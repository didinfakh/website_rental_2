@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-12">
    <div class="max-w-md w-full space-y-8 bg-white/5 p-10 rounded-3xl border border-white/10 backdrop-blur-xl">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold tracking-tighter">BERGABUNG</h2>
            <p class="mt-2 text-sm text-white/50">Mulai pengalaman berkendara mewah Anda</p>
        </div>
        <form class="mt-8 space-y-6" action="{{ route('register') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-widest text-white/40 mb-2">Nama Lengkap</label>
                    <input id="name" name="name" type="text" autocomplete="name" required class="appearance-none block w-full px-4 py-4 bg-white/5 border border-white/10 rounded-xl placeholder-white/20 text-white focus:outline-none focus:ring-2 focus:ring-white/20 focus:border-transparent transition-all sm:text-sm" placeholder="John Doe" value="{{ old('name') }}">
                </div>
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-widest text-white/40 mb-2">Email Address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required class="appearance-none block w-full px-4 py-4 bg-white/5 border border-white/10 rounded-xl placeholder-white/20 text-white focus:outline-none focus:ring-2 focus:ring-white/20 focus:border-transparent transition-all sm:text-sm" placeholder="john@example.com" value="{{ old('email') }}">
                </div>
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-widest text-white/40 mb-2">Password</label>
                    <input id="password" name="password" type="password" required class="appearance-none block w-full px-4 py-4 bg-white/5 border border-white/10 rounded-xl placeholder-white/20 text-white focus:outline-none focus:ring-2 focus:ring-white/20 focus:border-transparent transition-all sm:text-sm" placeholder="••••••••">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-widest text-white/40 mb-2">Konfirmasi Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="appearance-none block w-full px-4 py-4 bg-white/5 border border-white/10 rounded-xl placeholder-white/20 text-white focus:outline-none focus:ring-2 focus:ring-white/20 focus:border-transparent transition-all sm:text-sm" placeholder="••••••••">
                </div>
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-4 px-4 bg-white text-black text-sm font-bold rounded-xl hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white transition-all uppercase tracking-widest">
                    BUAT AKUN
                </button>
            </div>
            
            <div class="text-center text-sm text-white/40">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-white hover:underline">Masuk disini</a>
            </div>
        </form>
    </div>
</div>
@endsection
