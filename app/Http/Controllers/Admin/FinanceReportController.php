<?php
namespace App\Http\Controllers\Admin;

use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FinanceReportController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->start_date ?? now()->startOfMonth();
        $end   = $request->end_date ?? now()->endOfDay();

        $baseQuery = Transaction::where('status', 'paid')
            ->whereBetween('created_at', [$start, $end]);

        return view('admin.reports.finance', [
            'start' => $start,
            'end'   => $end,

            'total' => (clone $baseQuery)->sum('total_amount'),

            'membership' => (clone $baseQuery)
                ->where('type', 'membership')
                ->sum('total_amount'),

            'pt' => (clone $baseQuery)
                ->where('type', 'pt')
                ->sum('total_amount'),

            'daily' => (clone $baseQuery)
                ->where('type', 'daily')
                ->sum('total_amount'),

            'byPayment' => (clone $baseQuery)
                ->selectRaw('payment_method, SUM(total_amount) as total')
                ->groupBy('payment_method')
                ->get(),

            'transactions' => (clone $baseQuery)
                ->latest()
                ->get()
        ]);
    }
}
