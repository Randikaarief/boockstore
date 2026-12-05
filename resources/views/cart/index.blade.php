@extends('layouts.app')
@section('title', 'Keranjang Belanja')

@section('content')

{{-- ── Page header ──────────────────────────────────────────────── --}}
<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-slate-800 mb-1">Keranjang Belanja</h1>
    <p class="text-slate-500 text-sm">Kelola buku yang ingin Anda beli</p>
</div>

@if(count($cart) > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ── Item list ─────────────────────────────────────────── --}}
        <div class="lg:col-span-2 space-y-4">
            @php $total = 0 @endphp
            @foreach($cart as $id => $details)
                @php $total += $details['price'] * $details['quantity'] @endphp

                <div class="card p-5" data-id="{{ $id }}">
                    <div class="flex gap-5">
                        {{-- Book cover --}}
                        <div class="shrink-0 w-20 h-28 rounded-lg overflow-hidden bg-slate-100 shadow-sm">
                            @if($details['cover_image'])
                                <img src="{{ asset('storage/' . $details['cover_image']) }}"
                                     alt="{{ $details['name'] }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        {{-- Details --}}
                        <div class="flex-grow min-w-0">
                            <h3 class="font-bold text-slate-800 mb-1 line-clamp-2">{{ $details['name'] }}</h3>
                            <p class="text-blue-600 font-semibold text-lg mb-4">Rp{{ number_format($details['price'], 0, ',', '.') }}<span class="text-slate-400 text-xs font-normal">/buku</span></p>

                            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                {{-- Qty update form --}}
                                <form action="{{ route('cart.update') }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <div class="qty-stepper">
                                        <button type="button" class="qty-btn" data-cart-decrement>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                                        </button>
                                        <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" class="qty-input">
                                        <button type="button" class="qty-btn" data-cart-increment>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        </button>
                                    </div>
                                    <button type="submit" class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline px-1 transition-colors">Perbarui</button>
                                </form>

                                {{-- Subtotal + delete --}}
                                <div class="flex items-center gap-4 sm:ml-auto">
                                    <div class="text-right">
                                        <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wide">Subtotal</p>
                                        <p class="font-bold text-slate-800">Rp{{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</p>
                                    </div>
                                    <form action="{{ route('cart.remove') }}" method="POST" data-confirm-delete>
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <button type="submit" class="btn-danger" title="Hapus dari keranjang">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ── Order summary sidebar ─────────────────────────────── --}}
        <div class="lg:col-span-1">
            <div class="card p-6 sticky top-24">
                <h2 class="text-lg font-bold text-slate-800 mb-5 pb-4 border-b border-slate-100">Ringkasan Pesanan</h2>

                <div class="space-y-3 mb-5">
                    <div class="flex justify-between text-sm text-slate-600">
                        <span>Subtotal ({{ count($cart) }} item)</span>
                        <span class="font-semibold">Rp{{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-slate-600">
                        <span>Biaya Pengiriman</span>
                        <span class="font-semibold text-green-600">Gratis</span>
                    </div>
                </div>

                <div class="flex justify-between font-bold text-slate-800 text-lg pt-4 border-t border-slate-200 mb-6">
                    <span>Total</span>
                    <span class="text-blue-600">Rp{{ number_format($total, 0, ',', '.') }}</span>
                </div>

                @auth
                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-primary w-full py-3 text-sm justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                            Lanjut ke Pembayaran
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-primary w-full py-3 text-sm justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        Login untuk Checkout
                    </a>
                @endauth

                <a href="{{ route('books.index') }}" class="btn-secondary w-full py-2.5 mt-3 text-sm justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Lanjut Belanja
                </a>
            </div>
        </div>
    </div>

@else
    {{-- Empty cart state --}}
    <div class="card p-16">
        <div class="flex flex-col items-center justify-center text-center">
            <div class="w-28 h-28 bg-slate-100 rounded-full flex items-center justify-center mb-6">
                <svg class="w-14 h-14 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-700 mb-2">Keranjang Masih Kosong</h2>
            <p class="text-slate-500 mb-8 max-w-sm">Belum ada buku yang kamu tambahkan. Yuk mulai pilih buku favoritmu!</p>
            <a href="{{ route('books.index') }}" class="btn-primary px-8 py-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Jelajahi Buku
            </a>
        </div>
    </div>
@endif

@endsection
