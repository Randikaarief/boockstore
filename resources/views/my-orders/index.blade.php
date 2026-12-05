@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')

{{-- ── Page header ──────────────────────────────────────────────── --}}
<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-slate-800 mb-1">Pesanan Saya</h1>
    <p class="text-slate-500 text-sm">Riwayat dan status semua pesanan Anda</p>
</div>

{{-- ── Order list ───────────────────────────────────────────────── --}}
<div class="space-y-5">
    @forelse ($orders as $order)
        <div class="card overflow-visible hover:shadow-md transition-shadow duration-200">
            {{-- Order header --}}
            <div class="p-5 sm:p-6 border-b border-slate-100">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-3 flex-wrap">
                        <h2 class="font-bold text-slate-800 text-lg">Pesanan #{{ $order->id }}</h2>

                        {{-- Status badge --}}
                        @php
                            $statusMap = [
                                'pending'   => ['label' => 'Menunggu',    'class' => 'badge-pending'],
                                'confirmed' => ['label' => 'Dikonfirmasi','class' => 'badge-confirmed'],
                                'shipped'   => ['label' => 'Dikirim',     'class' => 'badge-shipped'],
                                'cancelled' => ['label' => 'Dibatalkan',  'class' => 'badge-cancelled'],
                            ];
                            $s = $statusMap[$order->status] ?? ['label' => ucfirst($order->status), 'class' => 'badge-pending'];
                        @endphp
                        <span class="badge {{ $s['class'] }}">{{ $s['label'] }}</span>
                    </div>

                    <div class="flex items-center gap-4 text-xs text-slate-500">
                        <div class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ $order->created_at->format('d M Y') }}
                        </div>
                        <div class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $order->created_at->format('H:i') }} WIB
                        </div>
                        <div class="font-bold text-blue-600 text-sm">Rp{{ number_format($order->total_price, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            {{-- Order items --}}
            <div class="p-5 sm:p-6">
                <h3 class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-3">Item Pesanan</h3>
                <div class="space-y-3">
                    @foreach ($order->orderItems as $item)
                        <div class="flex items-center gap-4 p-3 bg-slate-50 rounded-xl">
                            {{-- Book thumbnail --}}
                            <div class="w-10 h-14 rounded-lg overflow-hidden bg-slate-200 shrink-0 shadow-sm">
                                @if($item->book->cover_image)
                                    <img src="{{ asset('storage/' . $item->book->cover_image) }}"
                                         alt="{{ $item->book->title }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <div class="flex-grow min-w-0">
                                <p class="font-semibold text-slate-800 text-sm truncate">{{ $item->book->title }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $item->quantity }} × Rp{{ number_format($item->price, 0, ',', '.') }}
                                </p>
                            </div>

                            <span class="font-bold text-slate-800 text-sm shrink-0">
                                Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                {{-- Order footer --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mt-5 pt-4 border-t border-slate-100">
                    <div class="flex items-center gap-1.5 text-xs text-slate-500">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Butuh bantuan?
                        <a href="#" class="text-blue-600 hover:text-blue-700 font-semibold">Hubungi kami</a>
                    </div>
                    <a href="{{ route('books.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-semibold flex items-center gap-1 self-end sm:self-auto">
                        Belanja Lagi
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="card p-16">
            <div class="flex flex-col items-center justify-center text-center">
                <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mb-5">
                    <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-slate-700 mb-2">Belum Ada Pesanan</h2>
                <p class="text-slate-500 mb-8 max-w-xs">Anda belum pernah melakukan pemesanan. Yuk mulai belanja buku!</p>
                <a href="{{ route('books.index') }}" class="btn-primary px-8 py-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Mulai Belanja
                </a>
            </div>
        </div>
    @endforelse
</div>

{{-- ── Pagination ───────────────────────────────────────────────── --}}
@if($orders->hasPages())
    <div class="mt-8">
        {{ $orders->links() }}
    </div>
@endif

@endsection
