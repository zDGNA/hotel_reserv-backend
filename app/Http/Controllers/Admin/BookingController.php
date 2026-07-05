<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'room'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('room', fn($r) => $r->where('name', 'like', "%{$search}%"));
            });
        }
        if ($request->filled('date')) {
            $query->whereDate('check_in', $request->date);
        }

        $bookings = $query->paginate(15)->withQueryString();

        $counts = [
            'all'       => Booking::count(),
            'pending'   => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'completed' => Booking::where('status', 'completed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
        ];

        return view('admin.bookings.index', compact('bookings', 'counts'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'room', 'transactions']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function confirm(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya booking berstatus pending yang dapat dikonfirmasi.');
        }
        $booking->update(['status' => 'confirmed']);
        return back()->with('success', "Booking {$booking->booking_code} berhasil dikonfirmasi.");
    }

    public function cancel(Booking $booking)
    {
        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Booking ini tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'cancelled', 'payment_status' => 'refunded']);

            if ($booking->payment_status === 'paid') {
                Transaction::create([
                    'booking_id' => $booking->id,
                    'user_id'    => $booking->user_id,
                    'title'      => "Refund {$booking->room->name}",
                    'type'       => 'refund',
                    'amount'     => $booking->total_price,
                    'date'       => now()->toDateString(),
                    'status'     => 'success',
                ]);
            }

            $booking->transactions()
                ->where('type', 'payment')
                ->where('status', 'pending')
                ->update(['status' => 'failed']);
        });

        return back()->with('success', "Booking {$booking->booking_code} berhasil dibatalkan.");
    }

    public function complete(Booking $booking)
    {
        if ($booking->status !== 'confirmed') {
            return back()->with('error', 'Hanya booking terkonfirmasi yang dapat diselesaikan.');
        }
        $booking->update(['status' => 'completed']);
        return back()->with('success', "Booking {$booking->booking_code} ditandai selesai.");
    }
}
