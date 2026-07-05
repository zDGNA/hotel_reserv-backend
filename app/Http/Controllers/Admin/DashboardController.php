<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $stats = [
            'total_rooms'       => Room::count(),
            'available_rooms'   => Room::where('is_available', true)->count(),
            'total_users'       => User::where('role', 'guest')->count(),
            'total_bookings'    => Booking::count(),
            'active_bookings'   => Booking::whereIn('status', ['pending', 'confirmed'])->count(),
            'checkin_today'     => Booking::whereDate('check_in', $today)
                                    ->whereIn('status', ['confirmed', 'completed'])->count(),
            'checkout_today'    => Booking::whereDate('check_out', $today)
                                    ->whereIn('status', ['confirmed', 'completed'])->count(),
            'revenue_today'     => Transaction::whereDate('date', $today)
                                    ->where('type', 'payment')->where('status', 'success')->sum('amount'),
            'revenue_month'     => Transaction::whereMonth('date', $today->month)
                                    ->whereYear('date', $today->year)
                                    ->where('type', 'payment')->where('status', 'success')->sum('amount'),
            'revenue_total'     => Transaction::where('type', 'payment')
                                    ->where('status', 'success')->sum('amount'),
        ];

        // Booking terbaru (5)
        $recentBookings = Booking::with(['user', 'room'])
            ->latest()->limit(5)->get();

        // Grafik pendapatan 7 hari terakhir
        $revenueChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $revenueChart[] = [
                'date'    => $date->format('d M'),
                'revenue' => (float) Transaction::whereDate('date', $date)
                                ->where('type', 'payment')
                                ->where('status', 'success')
                                ->sum('amount'),
            ];
        }

        return view('admin.dashboard.index', compact('stats', 'recentBookings', 'revenueChart'));
    }
}
