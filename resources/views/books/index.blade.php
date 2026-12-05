@extends('layouts.app')
@section('title', 'Katalog Buku Pilihan')

@section('content')

{{-- ── Hero Section Warm Editorial ──────────────────────────────── --}}
<div class="relative overflow-hidden rounded-3xl bg-[#181511] text-white p-8 sm:p-12 mb-12 shadow-2xl border border-[#E8E2D5]/20">
    {{-- Background Perpustakaan Klasik --}}
    <img src="{{ asset('images/hero-library.jpg') }}"
         alt="Latar Perpustakaan Klasik"
         class="absolute inset-0 w-full h-full object-cover object-center scale-105 opacity-90 pointer-events-none select-none">

    {{-- Overlay Gradient agar teks kiri tetap kontras & sisi kanan tetap terlihat estetik --}}
    <div class="absolute inset-0 bg-gradient-to-r from-[#181511]/95 via-[#181511]/80 to-[#181511]/25 pointer-events-none"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-[#181511]/70 via-transparent to-[#181511]/30 pointer-events-none"></div>
    <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-[#C58B38]/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 max-w-3xl">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#C58B38]/20 border border-[#C58B38]/40 text-[#E3AE5D] text-xs font-bold tracking-widest uppercase mb-4">
            <span>✦ Kurasi Terbaik 2026</span>
        </div>
        
        <h1 class="font-serif text-4xl sm:text-5xl font-extrabold tracking-tight leading-tight mb-4 text-[#F8F6F0]">
            Buka Jendela Dunia dengan <br><span class="text-[#C58B38]">Bacaan Penuh Inspirasi</span>
        </h1>
        
        <p class="text-sm sm:text-base text-[#D4C9BC] max-w-xl mb-8 leading-relaxed">
            Temukan ribuan karya penulis legendaris hingga karya kontemporer. Kualitas cetak terjamin dan dikirim aman sampai ke rumah Anda.
        </p>

        {{-- Filter Bar Integrasi --}}
        <form action="{{ route('books.index') }}" method="GET" class="bg-white/10 backdrop-blur-md p-2 rounded-2xl border border-white/20 flex flex-col sm:flex-row gap-2 max-w-2xl">
            <div class="relative flex-grow">
                <svg class="w-4 h-4 text-white/50 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}"
                    placeholder="Cari judul buku atau nama penulis..." 
                    class="w-full pl-11 pr-4 py-3 bg-white/15 focus:bg-white text-white focus:text-[#181511] placeholder:text-white/60 text-xs sm:text-sm rounded-xl outline-none transition-all"
                >
            </div>
            
            <select name="genre" class="px-4 py-3 bg-white/15 focus:bg-white text-white focus:text-[#181511] text-xs sm:text-sm rounded-xl outline-none transition-all cursor-pointer">
                <option value="" class="text-gray-800">Semua Kategori</option>
                @foreach($genres as $genre)
                    <option value="{{ $genre->id }}" {{ request('genre') == $genre->id ? 'selected' : '' }} class="text-gray-800">
                        {{ $genre->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn-primary py-3 px-6 text-sm shrink-0">
                Temukan
            </button>
        </form>
    </div>
</div>

{{-- ── Kategori Quick Filter (Pill Carousel) ───────────────────── --}}
<div class="flex items-center gap-2 overflow-x-auto pb-4 mb-8 no-scrollbar">
    <span class="text-xs font-bold text-[#73695C] uppercase tracking-wider shrink-0 mr-2">Genre:</span>
    <a href="{{ route('books.index') }}" class="px-4 py-2 rounded-full text-xs font-bold transition-all shrink-0 {{ !request('genre') ? 'bg-[#C58B38] text-white shadow-sm' : 'bg-white text-[#181511] border border-[#E8E2D5] hover:border-[#C58B38]' }}">
        Semua Koleksi
    </a>
    @foreach($genres as $g)
        <a href="{{ route('books.index', ['genre' => $g->id, 'search' => request('search')]) }}" 
           class="px-4 py-2 rounded-full text-xs font-semibold transition-all shrink-0 {{ request('genre') == $g->id ? 'bg-[#C58B38] text-white shadow-sm' : 'bg-white text-[#181511] border border-[#E8E2D5] hover:border-[#C58B38]' }}">
            {{ $g->name }}
        </a>
    @endforeach
</div>

{{-- ── Grid Header ─────────────────────────────────────────────── --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="font-serif text-2xl font-bold text-[#181511]">Daftar Koleksi</h2>
        <p class="text-xs text-[#73695C]">Menampilkan {{ $books->total() }} buku tersedia</p>
    </div>
    @if(request('search') || request('genre'))
        <a href="{{ route('books.index') }}" class="text-xs text-[#C58B38] font-bold hover:underline flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            Reset Filter
        </a>
    @endif
</div>

{{-- ── Book Grid ────────────────────────────────────────────────── --}}
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
    @forelse ($books as $book)
        <div class="card group flex flex-col hover:-translate-y-1.5 transition-all duration-300">
            {{-- Cover Image --}}
            <a href="{{ route('books.show', $book) }}" class="block relative aspect-[2/3] overflow-hidden bg-gradient-to-br from-[#F2EDE4] to-[#E8E2D5]">
                @if ($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}"
                         alt="{{ $book->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center p-4 text-center">
                        <svg class="w-10 h-10 text-[#C58B38]/40 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#73695C]">Sampul Segera Hadir</span>
                    </div>
                @endif

                {{-- Status Overlay --}}
                @if($book->stock == 0)
                    <div class="absolute inset-0 bg-black/60 backdrop-blur-xs flex items-center justify-center p-2">
                        <span class="bg-[#C0392B] text-white text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider shadow">Stok Habis</span>
                    </div>
                @endif

                @if($book->genres->count() > 0)
                    <span class="absolute top-2 left-2 bg-[#181511]/70 backdrop-blur-sm text-white text-[9px] font-bold px-2 py-0.5 rounded-full">
                        {{ $book->genres->first()->name }}
                    </span>
                @endif
            </a>

            {{-- Detail --}}
            <div class="p-4 flex flex-col flex-grow">
                <h3 class="font-bold text-xs sm:text-sm text-[#181511] mb-1 line-clamp-2 leading-snug group-hover:text-[#C58B38] transition-colors">
                    <a href="{{ route('books.show', $book) }}">{{ $book->title }}</a>
                </h3>
                
                <p class="text-[11px] text-[#73695C] mb-3 truncate">{{ $book->author }}</p>

                <div class="mt-auto pt-3 border-t border-[#E8E2D5] flex items-center justify-between">
                    <div>
                        <span class="text-[10px] text-[#73695C] block leading-none mb-0.5">Harga</span>
                        <span class="font-extrabold text-sm sm:text-base text-[#C58B38]">
                            Rp{{ number_format($book->price, 0, ',', '.') }}
                        </span>
                    </div>

                    @if($book->stock > 0)
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                            <button type="submit" title="Tambah ke Keranjang" class="w-8 h-8 rounded-lg bg-[#FDF6EC] hover:bg-[#C58B38] text-[#C58B38] hover:text-white border border-[#C58B38]/30 flex items-center justify-center transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full py-16 text-center">
            <div class="w-20 h-20 mx-auto rounded-full bg-[#F2EDE4] flex items-center justify-center text-[#73695C] mb-4">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <h3 class="font-serif text-lg font-bold text-[#181511] mb-1">Buku Tidak Ditemukan</h3>
            <p class="text-xs text-[#73695C] mb-4">Coba cari dengan kata kunci lain atau pilih kategori yang berbeda.</p>
            <a href="{{ route('books.index') }}" class="btn-primary py-2 px-4 text-xs">Reset Pencarian</a>
        </div>
    @endforelse
</div>

{{-- ── Pagination ───────────────────────────────────────────────── --}}
@if($books->hasPages())
    <div class="mt-12">
        {{ $books->links() }}
    </div>
@endif

@endsection
