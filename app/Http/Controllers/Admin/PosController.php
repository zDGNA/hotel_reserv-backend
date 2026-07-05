<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'room'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('payment_status', 'unpaid')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $bookings = $query->paginate(10)->withQueryString();
        return view('admin.pos.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'room', 'transactions']);
        return view('admin.pos.show', compact('booking'));
    }

    public function processPayment(Request $request, Booking $booking)
    {
        $request->validate([
            'payment_method' => ['required', 'in:cash,transfer,qris,debit,credit'],
            'amount_paid'    => ['required', 'numeric', 'min:' . $booking->total_price],
            'notes'          => ['nullable', 'string', 'max:255'],
        ]);

        if ($booking->payment_status === 'paid') {
            return back()->with('error', 'Booking ini sudah lunas.');
        }

        DB::transaction(function () use ($request, $booking) {
            // Update booking
            $booking->update([
                'payment_status' => 'paid',
                'status'         => $booking->status === 'pending' ? 'confirmed' : $booking->status,
            ]);

            // Update atau buat transaksi
            $existing = $booking->transactions()->where('type', 'payment')->first();
            if ($existing) {
                $existing->update(['status' => 'success']);
            } else {
                Transaction::create([
                    'booking_id' => $booking->id,
                    'user_id'    => $booking->user_id,
                    'title'      => "Pembayaran {$booking->room->name}",
                    'type'       => 'payment',
                    'amount'     => $booking->total_price,
                    'date'       => now()->toDateString(),
                    'status'     => 'success',
                ]);
            }
        });

        $change = $request->amount_paid - $booking->total_price;

        return redirect()->route('admin.pos.show', $booking)
            ->with('success', "Pembayaran berhasil! Kembalian: Rp " . number_format($change, 0, ',', '.'));
    }
}
