@extends('layouts.admin')
@section('title', 'Kasir / POS')
@section('page-title', 'Kasir / POS')

@section('content')
<div class="space-y-4 pt-2">

    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-500">Daftar booking yang belum lunas dan siap diproses kasir.</p>
    </div>

    {{-- Search --}}
    <form method="GET" class="flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari kode booking atau nama tamu..."
            class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 w-72">
        <button type="submit" class="bg-slate-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-slate-600">
            <i class="fas fa-search mr-1"></i> Cari
        </button>
        @if(request('search'))
            <a href="{{ route('admin.pos.index') }}" class="border border-slate-300 text-slate-600 px-4 py-2 rounded-lg text-sm hover:bg-slate-50">Reset</a>
        @endif
    </form>

    {{-- Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse($bookings as $booking)
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-md transition-shadow">
            {{-- Kamar image --}}
            @if($booking->room->image_url)
            <img src="{{ $booking->room->image_url }}" alt="{{ $booking->room->name }}"
                 class="w-full h-28 object-cover">
            @else
            <div class="w-full h-28 bg-slate-100 flex items-center justify-center">
                <i class="fas fa-hotel text-slate-300 text-3xl"></i>
            </div>
            @endif

            <div class="p-4">
                {{-- Kode & status --}}
                <div class="flex items-center justify-between mb-2">
                    <span class="font-mono text-xs text-slate-500">{{ $booking->booking_code }}</span>
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium
                        {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>

                <h3 class="font-semibold text-slate-800 text-sm">{{ $booking->room->name }}</h3>
                <p class="text-xs text-slate-500 mb-3">{{ $booking->user->name ?? '-' }} · {{ $booking->guests }} tamu</p>

                <div class="grid grid-cols-2 gap-2 mb-4 text-xs">
                    <div class="bg-slate-50 rounded-lg p-2">
                        <p class="text-slate-400">Check-in</p>
                        <p class="font-medium text-slate-700">{{ $booking->check_in->format('d M Y') }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-2">
                        <p class="text-slate-400">Check-out</p>
                        <p class="font-medium text-slate-700">{{ $booking->check_out->format('d M Y') }}</p>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-400">Total Tagihan</p>
                        <p class="text-base font-bold text-slate-800">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                    </div>
                    <a href="{{ route('admin.pos.show', $booking) }}"
                       class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-cash-register mr-1"></i> Bayar
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-3 bg-white rounded-xl border border-slate-100 py-16 text-center text-slate-400">
            <i class="fas fa-check-circle text-4xl mb-3 block opacity-30"></i>
            <p>Tidak ada tagihan yang menunggu pembayaran</p>
        </div>
        @endforelse
    </div>

    <div>{{ $bookings->links() }}</div>
</div>
@endsection
