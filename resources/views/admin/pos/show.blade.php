@extends('layouts.admin')
@section('title', 'Proses Pembayaran')
@section('page-title', 'Kasir — Proses Pembayaran')

@section('content')
<div class="max-w-2xl pt-2 space-y-4">

    @if($booking->payment_status === 'paid')
    {{-- Sudah Lunas --}}
    <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center">
        <i class="fas fa-check-circle text-green-500 text-5xl mb-3"></i>
        <h2 class="text-xl font-bold text-green-800 mb-1">Pembayaran Lunas</h2>
        <p class="text-green-600 text-sm">Booking {{ $booking->booking_code }} sudah dibayar.</p>
        <a href="{{ route('admin.pos.index') }}" class="inline-block mt-4 bg-green-600 text-white px-5 py-2 rounded-lg text-sm hover:bg-green-700">
            Kembali ke POS
        </a>
    </div>
    @else

    {{-- Struk / Invoice --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="font-bold text-slate-800">Invoice Booking</h3>
                <p class="text-xs text-slate-400 font-mono">{{ $booking->booking_code }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-slate-400">Tanggal</p>
                <p class="text-sm font-medium">{{ now()->format('d M Y') }}</p>
            </div>
        </div>

        {{-- Detail Tamu & Kamar --}}
        <div class="grid grid-cols-2 gap-4 mb-5 text-sm">
            <div>
                <p class="text-xs text-slate-400 mb-1">Tamu</p>
                <p class="font-medium text-slate-800">{{ $booking->user->name ?? '-' }}</p>
                <p class="text-slate-500 text-xs">{{ $booking->user->phone ?? '' }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 mb-1">Kamar</p>
                <p class="font-medium text-slate-800">{{ $booking->room->name ?? '-' }}</p>
                <p class="text-slate-500 text-xs">{{ $booking->guests }} tamu</p>
            </div>
        </div>

        {{-- Rincian Harga --}}
        <div class="border-t border-slate-100 pt-4 space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-slate-500">Harga / malam</span>
                <span>Rp {{ number_format($booking->room->price ?? 0, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Durasi</span>
                <span>{{ $booking->nights }} malam</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Check-in</span>
                <span>{{ $booking->check_in->format('d M Y') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Check-out</span>
                <span>{{ $booking->check_out->format('d M Y') }}</span>
            </div>
            <div class="flex justify-between font-bold text-base border-t border-slate-200 pt-3 mt-3">
                <span>Total Tagihan</span>
                <span class="text-amber-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Form Pembayaran --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
        <h3 class="font-semibold text-slate-700 mb-4">Input Pembayaran</h3>
        <form action="{{ route('admin.pos.payment', $booking) }}" method="POST" class="space-y-4" id="posForm">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Metode Pembayaran <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-3 sm:grid-cols-5 gap-2">
                    @foreach(['cash' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS', 'debit' => 'Debit', 'credit' => 'Kredit'] as $val => $label)
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="{{ $val }}" class="sr-only peer"
                            {{ old('payment_method') === $val ? 'checked' : ($val === 'cash' ? 'checked' : '') }}>
                        <div class="border-2 border-slate-200 rounded-lg p-2 text-center text-xs font-medium text-slate-600
                                    peer-checked:border-amber-500 peer-checked:bg-amber-50 peer-checked:text-amber-700 transition-all">
                            {{ $label }}
                        </div>
                    </label>
                    @endforeach
                </div>
                @error('payment_method') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah Dibayar (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="amount_paid" id="amountPaid"
                    value="{{ old('amount_paid', $booking->total_price) }}"
                    min="{{ $booking->total_price }}"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 font-mono text-lg"
                    oninput="hitungKembalian()">
                @error('amount_paid') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Kembalian --}}
            <div class="bg-slate-50 rounded-lg p-4">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-slate-600">Total Tagihan:</span>
                    <span class="font-semibold text-slate-800">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center mt-2">
                    <span class="text-sm text-slate-600">Kembalian:</span>
                    <span class="font-bold text-lg text-green-600" id="kembalian">Rp 0</span>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Catatan (opsional)</label>
                <input type="text" name="notes" value="{{ old('notes') }}"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400"
                    placeholder="Catatan tambahan...">
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-600 text-white py-3 rounded-lg text-sm font-bold transition-colors">
                    <i class="fas fa-cash-register mr-2"></i> Proses Pembayaran
                </button>
                <a href="{{ route('admin.pos.index') }}" class="border border-slate-300 text-slate-600 px-5 py-3 rounded-lg text-sm hover:bg-slate-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
const total = {{ $booking->total_price }};
function hitungKembalian() {
    const bayar = parseFloat(document.getElementById('amountPaid').value) || 0;
    const kembalian = bayar - total;
    const el = document.getElementById('kembalian');
    if (kembalian >= 0) {
        el.textContent = 'Rp ' + kembalian.toLocaleString('id-ID');
        el.className = 'font-bold text-lg text-green-600';
    } else {
        el.textContent = 'Kurang Rp ' + Math.abs(kembalian).toLocaleString('id-ID');
        el.className = 'font-bold text-lg text-red-500';
    }
}
hitungKembalian();
</script>
@endpush
