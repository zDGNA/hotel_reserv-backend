<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['booking.room', 'user'])->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $transactions = $query->paginate(20)->withQueryString();

        // Summary untuk periode yang difilter
        $baseQuery = Transaction::query();
        if ($request->filled('date_from')) $baseQuery->whereDate('date', '>=', $request->date_from);
        if ($request->filled('date_to'))   $baseQuery->whereDate('date', '<=', $request->date_to);

        $summary = [
            'total_payment' => (float) (clone $baseQuery)->where('type', 'payment')->where('status', 'success')->sum('amount'),
            'total_refund'  => (float) (clone $baseQuery)->where('type', 'refund')->where('status', 'success')->sum('amount'),
            'count'         => $transactions->total(),
        ];
        $summary['net'] = $summary['total_payment'] - $summary['total_refund'];

        return view('admin.transactions.index', compact('transactions', 'summary'));
    }

    public function export(Request $request)
    {
        $query = Transaction::with(['booking', 'user'])->latest();

        if ($request->filled('date_from')) $query->whereDate('date', '>=', $request->date_from);
        if ($request->filled('date_to'))   $query->whereDate('date', '<=', $request->date_to);
        if ($request->filled('type'))      $query->where('type', $request->type);

        $transactions = $query->get();

        $filename = 'transaksi_' . now()->format('Ymd_His') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');
            // BOM untuk Excel UTF-8
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, ['ID', 'Tamu', 'Judul', 'Tipe', 'Jumlah', 'Tanggal', 'Status']);

            foreach ($transactions as $t) {
                fputcsv($file, [
                    $t->id,
                    $t->user->name ?? '-',
                    $t->title,
                    $t->type === 'payment' ? 'Pembayaran' : 'Refund',
                    $t->amount,
                    $t->date->format('d/m/Y'),
                    $t->status,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
