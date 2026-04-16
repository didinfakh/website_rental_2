<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Dream Drive') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-black text-white antialiased">
    <div x-data="{ mobileMenuOpen: false }" class="min-h-screen flex flex-col">
        <!-- Navbar -->
        <nav class="sticky top-0 z-50 bg-black/80 backdrop-blur-lg border-b border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20">
                    <div class="flex items-center">
                        <a href="{{ route('home') }}" class="text-2xl font-bold tracking-tighter hover:text-gray-300 transition-colors">
                            DREAM <span class="text-white/50">DRIVE</span>
                        </a>
                    </div>
                    
                    <!-- Desktop Nav -->
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="{{ route('cars.index') }}" class="text-sm font-medium hover:text-gray-400 transition-colors">Armada</a>
                        @auth
                            <a href="{{ route('bookings.index') }}" class="text-sm font-medium hover:text-gray-400 transition-colors">Booking Saya</a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium hover:text-gray-400 transition-colors text-yellow-500">Admin</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-sm font-medium hover:text-gray-400 transition-colors">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium hover:text-gray-400 transition-colors">Masuk</a>
                            <a href="{{ route('register') }}" class="bg-white text-black px-6 py-2.5 rounded-full text-sm font-bold hover:bg-gray-200 transition-all uppercase tracking-widest">Daftar</a>
                        @endauth
                    </div>

                    <!-- Mobile Toggle -->
                    <div class="md:hidden flex items-center">
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-white hover:text-gray-400">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                                <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen" x-transition class="md:hidden bg-black border-b border-white/10 px-4 py-8 space-y-4">
                <a href="{{ route('cars.index') }}" class="block text-lg font-medium">Armada</a>
                @auth
                    <a href="{{ route('bookings.index') }}" class="block text-lg font-medium">Booking Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block text-lg font-medium">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block text-lg font-medium text-gray-400">Masuk</a>
                    <a href="{{ route('register') }}" class="block text-lg font-bold">Daftar</a>
                @endauth
            </div>
        </nav>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 mt-4 w-full">
                <div class="bg-white text-black p-4 rounded-lg flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    <button @click="$el.parentElement.remove()" class="text-black/50 hover:text-black">&times;</button>
                </div>
            </div>
        @endif
        @if($errors->any())
            <div class="max-w-7xl mx-auto px-4 mt-4 w-full">
                <div class="bg-red-600 text-white p-4 rounded-lg">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <main class="flex-grow">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-black border-t border-white/10 py-12 px-4 sm:px-6 lg:px-8 mt-20">
            <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12">
                <div>
                    <h3 class="text-xl font-bold tracking-tighter mb-6">DREAM DRIVE</h3>
                    <p class="text-white/50 text-sm leading-relaxed">Penyedia layanan rental mobil mewah terpercaya di Indonesia. Nikmati perjalanan eksklusif dengan armada pilihan terbaik.</p>
                </div>
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-widest mb-6">Navigasi</h4>
                    <ul class="space-y-4 text-white/60 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('cars.index') }}" class="hover:text-white">Katalog Mobil</a></li>
                        <li><a href="#" class="hover:text-white">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-white">Bantuan</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-widest mb-6">Kontak</h4>
                    <p class="text-white/60 text-sm">Jakarta, Indonesia<br>+62 821 2345 6789<br>contact@dreamdrive.co.id</p>
                </div>
            </div>
            <div class="max-w-7xl mx-auto border-t border-white/5 mt-12 pt-8 text-center text-white/30 text-xs">
                &copy; {{ date('Y') }} Dream Drive Car Rental. Seluruh hak cipta dilindungi.
            </div>
        </footer>
    </div>
</body>
</html>
