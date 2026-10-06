<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $businessId = $user->business_id;

        $startDate = $request->input(
            'start_date',
            now()->startOfMonth()->toDateString()
        );

        $endDate = $request->input(
            'end_date',
            now()->toDateString()
        );

        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $transactions = Transaction::where(
            'business_id',
            $businessId
        )
            ->where('payment_status', 'paid')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        $totalRevenue = (clone $transactions)->sum('total');

        $transactionCount = (clone $transactions)->count();

        $totalDiscount = (clone $transactions)->sum('discount');

        $cashRevenue = (clone $transactions)
            ->where('payment_method', 'cash')
            ->sum('total');

        $qrisRevenue = (clone $transactions)
            ->where('payment_method', 'qris')
            ->sum('total');

        $transferRevenue = (clone $transactions)
            ->where('payment_method', 'transfer')
            ->sum('total');

        $dailySales = (clone $transactions)
            ->selectRaw('DATE(created_at) as date')
            ->selectRaw('SUM(total) as total')
            ->selectRaw('COUNT(*) as transaction_count')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->get();

        $paymentSummary = (clone $transactions)
            ->selectRaw('payment_method')
            ->selectRaw('SUM(total) as total')
            ->selectRaw('COUNT(*) as transaction_count')
            ->groupBy('payment_method')
            ->orderByDesc('total')
            ->get();

        $topProducts = collect();

        $transactionIds = (clone $transactions)
            ->pluck('id');

        if ($transactionIds->isNotEmpty()) {
            $topProducts = \App\Models\TransactionItem::query()
                ->whereIn('transaction_id', $transactionIds)
                ->join(
                    'products',
                    'transaction_items.product_id',
                    '=',
                    'products.id'
                )
                ->select(
                    'products.id',
                    'products.name'
                )
                ->selectRaw(
                    'SUM(transaction_items.quantity) as total_quantity'
                )
                ->selectRaw(
                    'SUM(transaction_items.subtotal) as total_sales'
                )
                ->groupBy(
                    'products.id',
                    'products.name'
                )
                ->orderByDesc('total_quantity')
                ->limit(10)
                ->get();
        }

        return view('reports.index', [
            'startDate' => $startDate,
            'endDate' => $endDate,

            'totalRevenue' => $totalRevenue,
            'transactionCount' => $transactionCount,
            'totalDiscount' => $totalDiscount,

            'cashRevenue' => $cashRevenue,
            'qrisRevenue' => $qrisRevenue,
            'transferRevenue' => $transferRevenue,

            'dailySales' => $dailySales,
            'paymentSummary' => $paymentSummary,
            'topProducts' => $topProducts,
        ]);
    }
}