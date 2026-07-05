@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6 pt-2">

    {{-- ── Stat Cards ──────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-slate-500 uppercase tracking-wide">Kamar Tersedia</span>
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-bed text-blue-600 text-xs"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-800">{{ $stats['available_rooms'] }}<span class="text-sm font-normal text-slate-400">/{{ $stats['total_rooms'] }}</span></p>
            <p class="text-xs text-slate-400 mt-1">Total kamar</p>
        </div>

        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-slate-500 uppercase tracking-wide">Booking Aktif</span>
                <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-check text-amber-600 text-xs"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-800">{{ $stats['active_bookings'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Pending & Confirmed</p>
        </div>

        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-slate-500 uppercase tracking-wide">Check-in Hari Ini</span>
                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-sign-in-alt text-green-600 text-xs"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-800">{{ $stats['checkin_today'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Tamu masuk hari ini</p>
        </div>

        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-slate-500 uppercase tracking-wide">Total Tamu</span>
                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-purple-600 text-xs"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-800">{{ $stats['total_users'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Terdaftar</p>
        </div>
    </div>

    {{-- ── Revenue Cards ────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="bg-gradient-to-br from-slate-800 to-slate-700 rounded-xl p-5 text-white">
            <p class="text-xs text-slate-400 uppercase tracking-wide mb-2">Pendapatan Hari Ini</p>
            <p class="text-2xl font-bold">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-gradient-to-br from-blue-700 to-blue-600 rounded-xl p-5 text-white">
            <p class="text-xs text-blue-200 uppercase tracking-wide mb-2">Pendapatan Bulan Ini</p>
            <p class="text-2xl font-bold">Rp {{ number_format($stats['revenue_month'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-gradient-to-br from-amber-500 to-amber-400 rounded-xl p-5 text-white">
            <p class="text-xs text-amber-100 uppercase tracking-wide mb-2">Total Pendapatan</p>
            <p class="text-2xl font-bold">Rp {{ number_format($stats['revenue_total'], 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- ── Chart + Recent Bookings ──────────────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-4">
        {{-- Grafik --}}
        <div class="lg:col-span-3 bg-white rounded-xl p-5 shadow-sm border border-slate-100">
            <h3 class="text-sm font-semibold text-slate-700 mb-4">Pendapatan 7 Hari Terakhir</h3>
            <canvas id="revenueChart" height="120"></canvas>
        </div>

        {{-- Booking Terbaru --}}
        <div class="lg:col-span-2 bg-white rounded-xl p-5 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-slate-700">Booking Terbaru</h3>
                <a href="{{ route('admin.bookings.index') }}" class="text-xs text-blue-600 hover:underline">Lihat semua</a>
            </div>
            <div class="space-y-3">
                @forelse($recentBookings as $booking)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center flex-shrink-0 text-xs font-bold text-slate-600">
                        {{ strtoupper(substr($booking->user->name ?? 'G', 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-medium text-slate-800 truncate">{{ $booking->user->name ?? '-' }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ $booking->room->name ?? '-' }}</p>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium flex-shrink-0
                        @if($booking->status === 'confirmed') bg-green-100 text-green-700
                        @elseif($booking->status === 'pending') bg-amber-100 text-amber-700
                        @elseif($booking->status === 'completed') bg-blue-100 text-blue-700
                        @else bg-red-100 text-red-700 @endif">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>
                @empty
                <p class="text-xs text-slate-400 text-center py-4">Belum ada booking</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
const chartData = @json($revenueChart);
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: chartData.map(d => d.date),
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: chartData.map(d => d.revenue),
            backgroundColor: 'rgba(59,130,246,0.15)',
            borderColor: 'rgba(59,130,246,0.8)',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: v => 'Rp ' + (v/1000000).toFixed(1) + 'jt',
                    font: { size: 11 }
                },
                grid: { color: 'rgba(0,0,0,0.05)' }
            },
            x: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
    }
});
</script>
@endpush
