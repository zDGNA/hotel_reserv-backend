@extends('layouts.admin')
@section('title', 'Detail Booking')
@section('page-title', 'Detail Booking: ' . $booking->booking_code)

@section('content')
<div class="max-w-4xl pt-2 space-y-4">

    {{-- Header Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Kode Booking</p>
                <h2 class="text-2xl font-bold text-slate-800 font-mono">{{ $booking->booking_code }}</h2>
                <p class="text-xs text-slate-400 mt-1">Dibuat: {{ $booking->created_at->format('d M Y H:i') }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                {{-- Badge Status --}}
                <span class="text-sm px-3 py-1.5 rounded-full font-semibold
                    @if($booking->status === 'confirmed') bg-green-100 text-green-700
                    @elseif($booking->status === 'pending') bg-amber-100 text-amber-700
                    @elseif($booking->status === 'completed') bg-blue-100 text-blue-700
                    @else bg-red-100 text-red-700 @endif">
                    <i class="fas fa-circle text-xs mr-1"></i>{{ ucfirst($booking->status) }}
                </span>
                {{-- Badge Pembayaran --}}
                <span class="text-sm px-3 py-1.5 rounded-full font-semibold
                    @if($booking->payment_status === 'paid') bg-green-100 text-green-700
                    @elseif($booking->payment_status === 'refunded') bg-purple-100 text-purple-700
                    @else bg-slate-100 text-slate-600 @endif">
                    <i class="fas fa-credit-card text-xs mr-1"></i>{{ ucfirst($booking->payment_status) }}
                </span>
            </div>
        </div>

        {{-- Action Buttons --}}
        @if(in_array($booking->status, ['pending','confirmed']))
        <div class="flex flex-wrap gap-2 mt-5 pt-5 border-t border-slate-100">
            @if($booking->status === 'pending')
            <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <i class="fas fa-check mr-1"></i> Konfirmasi Booking
                </button>
            </form>
            @endif
            @if($booking->status === 'confirmed')
            <form action="{{ route('admin.bookings.complete', $booking) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <i class="fas fa-flag-checkered mr-1"></i> Tandai Selesai
                </button>
            </form>
            @if($booking->payment_status === 'unpaid')
            <a href="{{ route('admin.pos.show', $booking) }}"
               class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                <i class="fas fa-cash-register mr-1"></i> Proses Pembayaran
            </a>
            @endif
            @endif
            <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                @csrf @method('PATCH')
                <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <i class="fas fa-times mr-1"></i> Batalkan
                </button>
            </form>
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        {{-- Info Tamu --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5">
            <h3 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
                <i class="fas fa-user text-slate-400"></i> Informasi Tamu
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-slate-400">Nama</span>
                    <span class="font-medium text-slate-800">{{ $booking->user->name ?? '-' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-400">Email</span>
                    <span class="text-slate-700">{{ $booking->user->email ?? '-' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-400">No. Telepon</span>
                    <span class="text-slate-700">{{ $booking->user->phone ?? '-' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-400">Jumlah Tamu</span>
                    <span class="font-medium text-slate-800">{{ $booking->guests }} orang</span>
                </div>
            </div>
        </div>

        {{-- Info Kamar --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5">
            <h3 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
                <i class="fas fa-bed text-slate-400"></i> Informasi Kamar
            </h3>
            @if($booking->room->image_url)
            <img src="{{ $booking->room->image_url }}" alt="{{ $booking->room->name }}"
                 class="w-full h-28 object-cover rounded-lg mb-3">
            @endif
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-slate-400">Kamar</span>
                    <span class="font-medium text-slate-800">{{ $booking->room->name ?? '-' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-400">Kategori</span>
                    <span class="text-slate-700">{{ $booking->room->category ?? '-' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-400">Harga/malam</span>
                    <span class="text-slate-700">Rp {{ number_format($booking->room->price ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Detail Booking --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5">
        <h3 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
            <i class="fas fa-calendar text-slate-400"></i> Detail Menginap
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-slate-50 rounded-lg p-3 text-center">
                <p class="text-xs text-slate-400 mb-1">Check-in</p>
                <p class="font-semibold text-slate-800">{{ $booking->check_in->format('d M Y') }}</p>
            </div>
            <div class="bg-slate-50 rounded-lg p-3 text-center">
                <p class="text-xs text-slate-400 mb-1">Check-out</p>
                <p class="font-semibold text-slate-800">{{ $booking->check_out->format('d M Y') }}</p>
            </div>
            <div class="bg-slate-50 rounded-lg p-3 text-center">
                <p class="text-xs text-slate-400 mb-1">Durasi</p>
                <p class="font-semibold text-slate-800">{{ $booking->nights }} malam</p>
            </div>
            <div class="bg-amber-50 rounded-lg p-3 text-center">
                <p class="text-xs text-amber-600 mb-1">Total Harga</p>
                <p class="font-bold text-amber-700">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
            </div>
        </div>
        @if($booking->notes)
        <div class="mt-4 bg-blue-50 rounded-lg p-3">
            <p class="text-xs text-blue-600 font-medium mb-1">Catatan Tamu:</p>
            <p class="text-sm text-slate-700">{{ $booking->notes }}</p>
        </div>
        @endif
    </div>

    {{-- Riwayat Transaksi --}}
    @if($booking->transactions->count() > 0)
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5">
        <h3 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
            <i class="fas fa-receipt text-slate-400"></i> Riwayat Transaksi
        </h3>
        <div class="space-y-2">
            @foreach($booking->transactions as $trx)
            <div class="flex items-center justify-between py-2 border-b border-slate-50 last:border-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center
                        {{ $trx->type === 'refund' ? 'bg-purple-100' : 'bg-blue-100' }}">
                        <i class="fas {{ $trx->type === 'refund' ? 'fa-undo text-purple-600' : 'fa-money-bill text-blue-600' }} text-xs"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-700">{{ $trx->title }}</p>
                        <p class="text-xs text-slate-400">{{ $trx->date->format('d M Y') }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold {{ $trx->type === 'refund' ? 'text-purple-600' : 'text-slate-800' }}">
                        {{ $trx->type === 'refund' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                    </p>
                    <span class="text-xs px-2 py-0.5 rounded-full
                        @if($trx->status === 'success') bg-green-100 text-green-700
                        @elseif($trx->status === 'failed') bg-red-100 text-red-700
                        @else bg-amber-100 text-amber-700 @endif">
                        {{ ucfirst($trx->status) }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <a href="{{ route('admin.bookings.index') }}"
       class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-800">
        <i class="fas fa-arrow-left"></i> Kembali ke daftar booking
    </a>
</div>
@endsection
