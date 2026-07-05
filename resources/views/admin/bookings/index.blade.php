@extends('layouts.admin')
@section('title', 'Manajemen Booking')
@section('page-title', 'Manajemen Booking')

@section('content')
<div class="space-y-4 pt-2">

    {{-- Status Tabs --}}
    <div class="flex gap-2 flex-wrap">
        @foreach(['' => 'Semua', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $val => $label)
        <a href="{{ route('admin.bookings.index', array_merge(request()->except('status','page'), $val ? ['status' => $val] : [])) }}"
           class="px-4 py-1.5 rounded-full text-xs font-medium transition-colors
           {{ request('status', '') === $val
               ? 'bg-slate-800 text-white'
               : 'bg-white text-slate-600 border border-slate-300 hover:bg-slate-50' }}">
            {{ $label }}
            <span class="ml-1 opacity-70">
                ({{ $counts[$val === '' ? 'all' : $val] ?? 0 }})
            </span>
        </a>
        @endforeach
    </div>

    {{-- Filter --}}
    <form method="GET" class="flex gap-2 flex-wrap items-center">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Kode booking / nama tamu / kamar..."
            class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 w-64">
        <input type="date" name="date" value="{{ request('date') }}"
            class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
        <button type="submit" class="bg-slate-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-slate-600">
            <i class="fas fa-search mr-1"></i> Cari
        </button>
        @if(request()->hasAny(['search','date']))
            <a href="{{ route('admin.bookings.index', request('status') ? ['status' => request('status')] : []) }}"
               class="border border-slate-300 text-slate-600 px-4 py-2 rounded-lg text-sm hover:bg-slate-50">Reset</a>
        @endif
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase">Kode</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Tamu</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Kamar</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Check-in</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Check-out</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Total</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Status</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Bayar</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($bookings as $booking)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-3 font-mono text-xs text-slate-600">{{ $booking->booking_code }}</td>
                    <td class="px-4 py-3">
                        <p class="font-medium text-slate-800">{{ $booking->user->name ?? '-' }}</p>
                        <p class="text-xs text-slate-400">{{ $booking->user->phone ?? '' }}</p>
                    </td>
                    <td class="px-4 py-3 text-slate-700">{{ $booking->room->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-slate-600 text-xs">{{ $booking->check_in->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-slate-600 text-xs">{{ $booking->check_out->format('d M Y') }}</td>
                    <td class="px-4 py-3 font-medium text-slate-800">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium
                            @if($booking->status === 'confirmed') bg-green-100 text-green-700
                            @elseif($booking->status === 'pending') bg-amber-100 text-amber-700
                            @elseif($booking->status === 'completed') bg-blue-100 text-blue-700
                            @else bg-red-100 text-red-700 @endif">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium
                            @if($booking->payment_status === 'paid') bg-green-100 text-green-700
                            @elseif($booking->payment_status === 'refunded') bg-purple-100 text-purple-700
                            @else bg-slate-100 text-slate-600 @endif">
                            {{ ucfirst($booking->payment_status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.bookings.show', $booking) }}"
                               class="text-slate-500 hover:text-blue-600 transition-colors" title="Detail">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            @if($booking->status === 'pending')
                            <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-slate-500 hover:text-green-600 transition-colors" title="Konfirmasi">
                                    <i class="fas fa-check text-sm"></i>
                                </button>
                            </form>
                            @endif
                            @if($booking->status === 'confirmed')
                            <form action="{{ route('admin.bookings.complete', $booking) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-slate-500 hover:text-blue-600 transition-colors" title="Selesaikan">
                                    <i class="fas fa-flag-checkered text-sm"></i>
                                </button>
                            </form>
                            @endif
                            @if(in_array($booking->status, ['pending','confirmed']))
                            <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST"
                                  onsubmit="return confirm('Batalkan booking {{ $booking->booking_code }}?')">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-slate-500 hover:text-red-600 transition-colors" title="Batalkan">
                                    <i class="fas fa-times text-sm"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-12 text-slate-400">
                        <i class="fas fa-calendar-times text-3xl mb-3 block opacity-30"></i>
                        Tidak ada data booking
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-slate-100">
            {{ $bookings->links() }}
        </div>
    </div>
</div>
@endsection
