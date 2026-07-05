@extends('layouts.admin')
@section('title', 'Laporan Transaksi')
@section('page-title', 'Laporan & Transaksi')

@section('content')
<div class="space-y-4 pt-2">

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs text-slate-400 uppercase tracking-wide">Total Pemasukan</span>
                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-arrow-up text-green-600 text-xs"></i>
                </div>
            </div>
            <p class="text-xl font-bold text-slate-800">Rp {{ number_format($summary['total_payment'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs text-slate-400 uppercase tracking-wide">Total Refund</span>
                <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-arrow-down text-red-500 text-xs"></i>
                </div>
            </div>
            <p class="text-xl font-bold text-slate-800">Rp {{ number_format($summary['total_refund'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-gradient-to-br from-slate-800 to-slate-700 rounded-xl p-5 text-white">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs text-slate-400 uppercase tracking-wide">Net Pendapatan</span>
                <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-white text-xs"></i>
                </div>
            </div>
            <p class="text-xl font-bold">Rp {{ number_format($summary['net'], 0, ',', '.') }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ $summary['count'] }} transaksi</p>
        </div>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-4">
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                    class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                    class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Tipe</label>
                <select name="type" class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
                    <option value="">Semua</option>
                    <option value="payment" {{ request('type') === 'payment' ? 'selected' : '' }}>Pembayaran</option>
                    <option value="refund" {{ request('type') === 'refund' ? 'selected' : '' }}>Refund</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Status</label>
                <select name="status" class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
                    <option value="">Semua</option>
                    <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>Berhasil</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Gagal</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Nama tamu / judul..."
                    class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 w-44">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-slate-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-slate-600 h-[38px]">
                    <i class="fas fa-filter mr-1"></i> Filter
                </button>
                @if(request()->hasAny(['date_from','date_to','type','status','search']))
                <a href="{{ route('admin.transactions.index') }}"
                   class="border border-slate-300 text-slate-600 px-4 py-2 rounded-lg text-sm hover:bg-slate-50 h-[38px] flex items-center">
                    Reset
                </a>
                @endif
                <a href="{{ route('admin.transactions.export', request()->all()) }}"
                   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm h-[38px] flex items-center gap-1">
                    <i class="fas fa-file-csv"></i> Export CSV
                </a>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase">ID</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Tamu</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Keterangan</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Tipe</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Jumlah</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Tanggal</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($transactions as $trx)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-3 text-xs text-slate-400 font-mono">#{{ $trx->id }}</td>
                    <td class="px-4 py-3">
                        <p class="font-medium text-slate-700">{{ $trx->user->name ?? '-' }}</p>
                        @if($trx->booking)
                        <p class="text-xs text-slate-400 font-mono">{{ $trx->booking->booking_code }}</p>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-slate-600">{{ $trx->title }}</td>
                    <td class="px-4 py-3">
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium
                            {{ $trx->type === 'payment' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                            {{ $trx->type === 'payment' ? 'Pembayaran' : 'Refund' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 font-semibold
                        {{ $trx->type === 'refund' ? 'text-purple-600' : 'text-slate-800' }}">
                        {{ $trx->type === 'refund' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $trx->date->format('d M Y') }}</td>
                    <td class="px-4 py-3">
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium
                            @if($trx->status === 'success') bg-green-100 text-green-700
                            @elseif($trx->status === 'failed') bg-red-100 text-red-700
                            @else bg-amber-100 text-amber-700 @endif">
                            {{ ucfirst($trx->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-12 text-slate-400">
                        <i class="fas fa-receipt text-3xl mb-3 block opacity-30"></i>
                        Tidak ada data transaksi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-slate-100">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection
