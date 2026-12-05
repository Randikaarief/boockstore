@extends('layouts.app')
@section('title', 'Pesanan Berhasil')

@section('content')
<div class="flex items-center justify-center py-16 px-4">
    <div class="w-full max-w-lg text-center">

        {{-- Success icon --}}
        <div class="relative inline-flex items-center justify-center mb-8">
            <div class="w-28 h-28 bg-green-100 rounded-full flex items-center justify-center shadow-inner">
                <svg class="w-14 h-14 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            {{-- Animated ring --}}
            <div class="absolute inset-0 w-28 h-28 rounded-full border-4 border-green-300 opacity-40 animate-ping" style="animation-duration:2s;"></div>
        </div>

        <h1 class="text-4xl font-extrabold text-slate-800 mb-3">Pesanan Berhasil! 🎉</h1>
        <p class="text-slate-600 text-lg mb-2">Terima kasih telah berbelanja di Bookstore.</p>
        <p class="text-slate-500 text-sm mb-10 max-w-sm mx-auto">
            Pesanan Anda telah diterima dan sedang menunggu konfirmasi admin. Kami akan segera memprosesnya.
        </p>

        {{-- Info box --}}
        <div class="bg-blue-50 border border-blue-100 rounded-xl p-5 mb-8 text-left">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-blue-800 mb-1">Apa yang terjadi selanjutnya?</p>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li>✓ Admin akan mengkonfirmasi pesanan Anda</li>
                        <li>✓ Buku akan disiapkan dan dikirimkan</li>
                        <li>✓ Pantau status di halaman "Pesanan Saya"</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- CTAs --}}
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('my-orders.index') }}" class="btn-primary px-6 py-3 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Lihat Pesanan Saya
            </a>
            <a href="{{ route('books.index') }}" class="btn-secondary px-6 py-3 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Lanjutkan Belanja
            </a>
        </div>

    </div>
</div>
@endsection
