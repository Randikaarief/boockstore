@extends('layouts.app')
@section('title', $book->title)

@section('content')

{{-- ── Breadcrumb ───────────────────────────────────────────────── --}}
<nav class="flex items-center space-x-1.5 text-sm text-slate-500 mb-6" aria-label="Breadcrumb">
    <a href="{{ route('books.index') }}" class="hover:text-blue-600 transition-colors font-medium">Beranda</a>
    <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span class="text-slate-800 font-semibold truncate max-w-[200px]">{{ $book->title }}</span>
</nav>

{{-- ── Main card ────────────────────────────────────────────────── --}}
<div class="card overflow-visible">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-0">

        {{-- Cover image column --}}
        <div class="lg:col-span-2 bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center p-10 min-h-[380px]">
            @if ($book->cover_image)
                <img src="{{ asset('storage/' . $book->cover_image) }}"
                     alt="{{ $book->title }}"
                     class="max-w-full max-h-[480px] rounded-xl shadow-2xl object-contain">
            @else
                <div class="w-56 h-80 bg-white flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 shadow-sm">
                    <svg class="w-20 h-20 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <span class="text-slate-400 text-sm font-medium">Gambar Tidak Tersedia</span>
                </div>
            @endif
        </div>

        {{-- Detail column --}}
        <div class="lg:col-span-3 p-8 lg:p-10 flex flex-col">

            {{-- Genres --}}
            <div class="flex flex-wrap gap-2 mb-4">
                @foreach ($book->genres as $genre)
                    <a href="{{ route('books.index', ['genre' => $genre->id]) }}"
                       class="inline-block bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-full px-3 py-1 text-xs font-semibold transition-colors">
                        {{ $genre->name }}
                    </a>
                @endforeach
            </div>

            <h1 class="text-3xl lg:text-4xl font-extrabold text-slate-800 leading-tight mb-3">{{ $book->title }}</h1>

            <div class="flex items-center text-slate-500 mb-6">
                <svg class="w-4 h-4 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span class="text-sm">oleh <span class="font-semibold text-slate-700">{{ $book->author }}</span></span>
            </div>

            {{-- Description --}}
            <div class="flex-grow mb-8">
                <h3 class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2">Deskripsi</h3>
                <p class="text-slate-600 leading-relaxed text-sm">
                    {{ $book->description ?: 'Deskripsi belum tersedia untuk buku ini.' }}
                </p>
            </div>

            {{-- Price + stock --}}
            <div class="border-t border-slate-100 pt-6 mb-6">
                <div class="flex items-end justify-between mb-6">
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-wide font-semibold mb-1">Harga</p>
                        <span class="font-extrabold text-4xl text-blue-600">Rp{{ number_format($book->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-slate-400 uppercase tracking-wide font-semibold mb-1">Stok</p>
                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold
                            {{ $book->stock > 10 ? 'bg-green-100 text-green-800' : ($book->stock > 0 ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                            {{ $book->stock > 0 ? $book->stock . ' tersedia' : 'Stok Habis' }}
                        </span>
                    </div>
                </div>

                @if($book->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="flex items-end gap-3">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Jumlah</label>
                            <div class="qty-stepper">
                                <button type="button" id="qty-decrement" class="qty-btn">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                                </button>
                                <input type="number" id="quantity" name="quantity"
                                       value="1" min="1" max="{{ $book->stock }}"
                                       class="qty-input">
                                <button type="button" id="qty-increment" class="qty-btn">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary flex-grow py-3 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            Tambah ke Keranjang
                        </button>
                    </form>
                @else
                    <div class="flex items-center space-x-3 p-4 bg-red-50 border border-red-100 rounded-xl">
                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-sm text-red-700 font-medium">Stok buku ini sedang habis. Silakan cek kembali nanti.</p>
                    </div>
                @endif
            </div>

            {{-- Back button --}}
            <a href="{{ route('books.index') }}" class="btn-secondary self-start text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Katalog
            </a>
        </div>
    </div>
</div>

@endsection
