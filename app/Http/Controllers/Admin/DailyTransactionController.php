<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;

class DailyTransactionController extends Controller
{
    public function create()
    {
        return view('admin.transactions.daily');
    }

    public function store(Request $request)
    {
        $request->validate([
            'guest_name' => 'required',
            'total_amount' => 'required|numeric',
        ]);

        Transaction::create([
            'transaction_code' => 'TRX-' . time(),
            'type' => 'daily',
            'source' => 'onsite',
            'total_amount' => $request->total_amount,
            'payment_method' => $request->payment_method,
            'status' => 'paid',
        ]);

        return back()->with('success', 'Transaksi harian berhasil diproses');
    }
}
