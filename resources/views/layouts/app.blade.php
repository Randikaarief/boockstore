<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="BOOKSTOREKITA – Temukan dan beli buku favoritmu dengan kurasi terbaik.">
    <title>@yield('title', 'Katalog Buku') – BOOKSTOREKITA</title>
    
    <!-- Google Fonts: Plus Jakarta Sans & Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F6F0] font-sans antialiased text-[#181511] min-h-screen flex flex-col selection:bg-[#C58B38] selection:text-white">

@php
    $sharedGenres = \App\Models\Genre::all();
@endphp

@unless(request()->routeIs('login', 'register', 'password.*', 'verification.*'))
{{-- ═══════════════════════════ FLOATING GLASS NAVBAR ═══════════════════════════ --}}
<header class="sticky top-3 z-50 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full transition-all">
    <div class="glass-nav rounded-2xl shadow-lg px-4 sm:px-6 py-3">
        <div class="flex items-center justify-between gap-4">

            {{-- 1. Logo Brand --}}
            <a href="{{ route('books.index') }}" class="flex items-center gap-3 group shrink-0 text-decoration-none">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#9E6B24] via-[#C58B38] to-[#E3AE5D] flex items-center justify-center text-white shadow-md group-hover:scale-105 transition-transform duration-300">
                    <svg class="w-5 h-5 drop-shadow-sm" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <div class="font-serif text-lg font-black tracking-wide text-[#181511] group-hover:text-[#C58B38] transition-colors leading-none uppercase">
                        BOOKSTORE<span class="text-[#C58B38]">KITA</span>
                    </div>
                    <span class="text-[9px] tracking-widest uppercase font-bold text-[#73695C]">Toko Buku Online</span>
                </div>
            </a>

            {{-- 2. Desktop Pill Nav --}}
            <nav class="hidden lg:flex items-center gap-1.5 bg-[#F2EDE4]/70 p-1.5 rounded-full border border-[#E8E2D5]">
                <a href="{{ route('books.index') }}" class="nav-pill {{ request()->routeIs('books.index') && !request('genre') ? 'active' : '' }}">
                    <span>Katalog Buku</span>
                </a>

                {{-- Dropdown Kategori --}}
                <div class="relative dropdown-trigger">
                    <button type="button" class="nav-pill {{ request('genre') ? 'active' : '' }}">
                        <span>Kategori</span>
                        <svg class="w-3.5 h-3.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <!-- Dropdown box -->
                    <div class="dropdown-menu absolute top-full left-0 mt-2 w-64 bg-white rounded-2xl shadow-2xl border border-[#E8E2D5] p-3 z-50">
                        <div class="text-[10px] font-bold text-[#73695C] px-3 py-1.5 uppercase tracking-wider">Pilih Kategori</div>
                        <div class="max-h-64 overflow-y-auto space-y-1">
                            @foreach($sharedGenres as $g)
                                <a href="{{ route('books.index', ['genre' => $g->id]) }}" 
                                   class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold hover:bg-[#FDF6EC] hover:text-[#C58B38] transition-colors {{ request('genre') == $g->id ? 'bg-[#FDF6EC] text-[#C58B38]' : 'text-[#181511]' }}">
                                    <span>{{ $g->name }}</span>
                                    <span class="text-[10px] bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full font-normal">
                                        {{ $g->books()->count() }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                @auth
                    <a href="{{ route('my-orders.index') }}" class="nav-pill {{ request()->routeIs('my-orders.*') ? 'active' : '' }}">
                        <span>Pesanan Saya</span>
                    </a>
                @endauth
            </nav>

            {{-- 3. Search Bar --}}
            <div class="relative flex-1 max-w-xs hidden md:block">
                <form action="{{ route('books.index') }}" method="GET">
                    <div class="relative">
                        <svg class="w-4 h-4 text-[#73695C] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input 
                            id="global-search-input"
                            type="text" 
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari judul atau penulis..." 
                            class="w-full pl-9 pr-4 py-2 text-xs bg-[#F2EDE4]/60 border border-[#E8E2D5] rounded-full focus:bg-white focus:border-[#C58B38] focus:ring-2 focus:ring-[#C58B38]/20 transition-all outline-none text-[#181511]"
                        >
                    </div>
                </form>
            </div>

            {{-- 4. Cart & User Auth --}}
            <div class="flex items-center gap-2.5 shrink-0">
                @php 
                    $cart = session('cart', []);
                    $cartCount = count($cart);
                    $cartSubtotal = 0;
                    foreach($cart as $item) {
                        $cartSubtotal += $item['price'] * $item['quantity'];
                    }
                @endphp

                <!-- Cart Dropdown -->
                <div class="relative dropdown-trigger">
                    <a href="{{ route('cart.index') }}" class="relative p-2.5 rounded-full bg-[#F2EDE4]/70 hover:bg-[#FDF6EC] text-[#181511] hover:text-[#C58B38] border border-[#E8E2D5] transition-all flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white font-extrabold text-[10px] w-5 h-5 rounded-full flex items-center justify-center border-2 border-white shadow-sm">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Mini Cart Popover -->
                    <div class="dropdown-menu absolute right-0 top-full mt-2 w-80 bg-white rounded-2xl shadow-2xl border border-[#E8E2D5] p-4 z-50">
                        <div class="flex items-center justify-between pb-3 border-b border-[#E8E2D5] mb-3">
                            <span class="font-bold text-xs uppercase tracking-wider text-[#73695C]">Keranjang Anda ({{ $cartCount }})</span>
                            <a href="{{ route('cart.index') }}" class="text-xs text-[#C58B38] font-semibold hover:underline">Buka Keranjang</a>
                        </div>
                        @if($cartCount > 0)
                            <div class="space-y-3 max-h-56 overflow-y-auto pr-1">
                                @foreach(array_slice($cart, 0, 4, true) as $id => $item)
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-14 bg-slate-100 rounded-md shrink-0 overflow-hidden border border-[#E8E2D5]">
                                            @if($item['cover_image'])
                                                <img src="{{ asset('storage/' . $item['cover_image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-bold text-[#181511] truncate">{{ $item['name'] }}</p>
                                            <p class="text-[11px] text-[#73695C]">{{ $item['quantity'] }} × Rp{{ number_format($item['price'], 0, ',', '.') }}</p>
                                        </div>
                                        <span class="text-xs font-extrabold text-[#C58B38]">
                                            Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                            <div class="border-t border-[#E8E2D5] pt-3 mt-3 flex items-center justify-between">
                                <div>
                                    <span class="text-[11px] text-[#73695C]">Subtotal</span>
                                    <p class="text-sm font-extrabold text-[#181511]">Rp{{ number_format($cartSubtotal, 0, ',', '.') }}</p>
                                </div>
                                <a href="{{ route('cart.index') }}" class="btn-primary py-2 px-3 text-xs">
                                    Checkout
                                </a>
                            </div>
                        @else
                            <div class="text-center py-6 text-[#73695C] text-xs">
                                <svg class="w-8 h-8 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                Keranjang masih kosong
                            </div>
                        @endif
                    </div>
                </div>

                @guest
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex text-xs font-bold text-[#181511] hover:text-[#C58B38] px-3 py-2 transition-colors">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary text-xs py-2 px-3.5">
                            Daftar
                        </a>
                    @endif
                @else
                    <!-- User Dropdown Menu -->
                    <div class="relative dropdown-trigger">
                        <button type="button" class="flex items-center gap-2 pl-1.5 pr-2.5 py-1 rounded-full bg-[#F2EDE4]/70 hover:bg-[#FDF6EC] border border-[#E8E2D5] transition-all">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-[#C58B38] to-[#E3AE5D] text-white font-bold text-xs flex items-center justify-center shadow-sm">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="hidden sm:block text-left">
                                <p class="text-xs font-bold text-[#181511] leading-tight max-w-[90px] truncate">{{ Auth::user()->name }}</p>
                                <p class="text-[10px] text-[#73695C] leading-none">{{ Auth::user()->is_admin ? 'Admin' : 'Member' }}</p>
                            </div>
                            <svg class="w-3.5 h-3.5 text-[#73695C]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div class="dropdown-menu absolute right-0 top-full mt-2 w-52 bg-white rounded-2xl shadow-2xl border border-[#E8E2D5] p-2 z-50">
                            <div class="px-3 py-2 border-b border-[#E8E2D5] mb-1">
                                <p class="text-xs font-bold text-[#181511]">{{ Auth::user()->name }}</p>
                                <p class="text-[10px] text-[#73695C] truncate">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="{{ route('my-orders.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold hover:bg-[#FDF6EC] hover:text-[#C58B38] transition-colors">
                                <svg class="w-4 h-4 text-[#73695C]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                Pesanan Saya
                            </a>
                            @if(Auth::user()->is_admin)
                                <a href="/admin" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-purple-700 hover:bg-purple-50 transition-colors">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Panel Admin
                                </a>
                            @endif
                            <div class="border-t border-[#E8E2D5] my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-red-600 hover:bg-red-50 transition-colors">
                                    <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest

                {{-- Hamburger Menu (Mobile) --}}
                <button id="mobile-menu-btn" class="p-2 rounded-xl bg-[#F2EDE4]/70 lg:hidden border border-[#E8E2D5] text-[#181511]" aria-label="Toggle Menu">
                    <span class="icon-bar"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></span>
                    <span class="icon-bar hidden"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></span>
                </button>
            </div>

        </div>

        {{-- Mobile dropdown menu --}}
        <div id="mobile-menu" class="hidden lg:hidden mt-3 pt-3 border-t border-[#E8E2D5] space-y-2">
            <form action="{{ route('books.index') }}" method="GET" class="mb-3">
                <input 
                    type="text" 
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul atau penulis..." 
                    class="w-full px-4 py-2 text-xs bg-[#F2EDE4]/60 border border-[#E8E2D5] rounded-xl outline-none"
                >
            </form>
            <a href="{{ route('books.index') }}" class="block px-3 py-2 text-sm font-semibold rounded-xl {{ request()->routeIs('books.index') ? 'bg-[#FDF6EC] text-[#C58B38]' : 'text-[#181511]' }}">
                Katalog Buku
            </a>
            @auth
                <a href="{{ route('my-orders.index') }}" class="block px-3 py-2 text-sm font-semibold rounded-xl text-[#181511]">
                    Pesanan Saya
                </a>
            @endauth
        </div>

    </div>
</header>
{{-- ═══════════════════════════ /NAVBAR ═══════════════════════════ --}}
@endunless

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex-grow w-full">
    @yield('content')
</main>

{{-- Toast Notification --}}
@if (session('success') || session('error'))
    <div id="toast-notification" class="fixed bottom-6 right-6 z-[100] animate-slide-in max-w-sm w-full">
        @if (session('success'))
            <div class="bg-white border-l-4 border-[#2D7A4A] text-[#181511] py-4 px-5 rounded-2xl shadow-2xl flex items-start space-x-3 border border-[#E8E2D5]">
                <svg class="w-5 h-5 text-[#2D7A4A] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium text-sm">{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-white border-l-4 border-[#C0392B] text-[#181511] py-4 px-5 rounded-2xl shadow-2xl flex items-start space-x-3 border border-[#E8E2D5]">
                <svg class="w-5 h-5 text-[#C0392B] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium text-sm">{{ session('error') }}</span>
            </div>
        @endif
    </div>
@endif

@unless(request()->routeIs('login', 'register', 'password.*', 'verification.*'))
{{-- Footer --}}
<footer class="bg-[#181511] text-[#F8F6F0] mt-20 pt-14 pb-10 border-t border-[#E8E2D5]/15">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
            
            <div class="md:col-span-1">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-[#9E6B24] to-[#E3AE5D] flex items-center justify-center text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <span class="font-serif text-lg font-bold tracking-wide text-white uppercase">BOOKSTORE<span class="text-[#C58B38]">KITA</span></span>
                </div>
                <p class="text-xs text-[#9E9689] leading-relaxed">
                    Toko buku online terkurasi untuk menemani perjalanan literasi dan pengetahuan Anda.
                </p>
            </div>

            <div>
                <h4 class="font-bold text-xs uppercase tracking-widest text-white mb-3">Navigasi</h4>
                <ul class="space-y-2 text-xs text-[#9E9689]">
                    <li><a href="{{ route('books.index') }}" class="hover:text-white transition-colors">Semua Katalog</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-white transition-colors">Keranjang Belanja</a></li>
                    <li><a href="{{ route('my-orders.index') }}" class="hover:text-white transition-colors">Pesanan Saya</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-xs uppercase tracking-widest text-white mb-3">Kategori</h4>
                <ul class="space-y-2 text-xs text-[#9E9689]">
                    @foreach($sharedGenres->take(4) as $g)
                        <li><a href="{{ route('books.index', ['genre' => $g->id]) }}" class="hover:text-white transition-colors">{{ $g->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-xs uppercase tracking-widest text-white mb-3">Layanan</h4>
                <ul class="space-y-2 text-xs text-[#9E9689]">
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#C58B38]"></span>
                        <span>Transaksi Aman & Terenkripsi</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#C58B38]"></span>
                        <span>Pengiriman Cepat Seluruh Indonesia</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#C58B38]"></span>
                        <span>100% Produk Buku Asli</span>
                    </li>
                </ul>
            </div>

        </div>

        <div class="pt-6 border-t border-[#E8E2D5]/10 flex flex-col sm:flex-row items-center justify-between text-xs text-[#73695C] gap-3">
            <p>&copy; {{ date('Y') }} BOOKSTOREKITA. All rights reserved.</p>
            <div class="flex gap-4">
                <a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                <a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a>
            </div>
        </div>
    </div>
</footer>
@endunless

</body>
</html>
