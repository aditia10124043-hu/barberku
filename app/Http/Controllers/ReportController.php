<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $transactions = fn () => Transaction::query()
            ->whereDate('paid_at', '>=', $from)
            ->whereDate('paid_at', '<=', $to);

        $items = fn () => TransactionItem::query()
            ->join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->whereDate('transactions.paid_at', '>=', $from)
            ->whereDate('transactions.paid_at', '<=', $to);

        $totalOmzet = $transactions()->sum('total');
        $jumlahTransaksi = $transactions()->count();
        $rataRata = $jumlahTransaksi > 0 ? round($totalOmzet / $jumlahTransaksi) : 0;

        $perMetode = $transactions()
            ->select('payment_method', DB::raw('COUNT(*) as jumlah'), DB::raw('SUM(total) as omzet'))
            ->groupBy('payment_method')
            ->orderByDesc('omzet')
            ->get();

        $perBarber = $items()
            ->join('barbers', 'barbers.id', '=', 'transaction_items.barber_id')
            ->select(
                'barbers.name',
                DB::raw('SUM(transaction_items.qty) as total_qty'),
                DB::raw('SUM(transaction_items.price * transaction_items.qty) as omzet')
            )
            ->groupBy('barbers.id', 'barbers.name')
            ->orderByDesc('omzet')
            ->get();

        $perLayanan = $items()
            ->join('services', 'services.id', '=', 'transaction_items.service_id')
            ->select(
                'services.name',
                DB::raw('SUM(transaction_items.qty) as total_qty'),
                DB::raw('SUM(transaction_items.price * transaction_items.qty) as omzet')
            )
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('total_qty')
            ->get();

        $perHari = $transactions()
            ->select(DB::raw('DATE(paid_at) as tanggal'), DB::raw('COUNT(*) as jumlah'), DB::raw('SUM(total) as omzet'))
            ->groupBy(DB::raw('DATE(paid_at)'))
            ->orderBy('tanggal')
            ->get();

        return view('reports.index', compact(
            'from', 'to', 'totalOmzet', 'jumlahTransaksi', 'rataRata',
            'perMetode', 'perBarber', 'perLayanan', 'perHari'
        ));
    }
}