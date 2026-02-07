<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;

class OnlineTransactionController extends Controller
{
    public function index()
    {
        return view('admin.transactions.online', [
            'transactions' => Transaction::where('source', 'online')->get()
        ]);
    }

    public function approve(Transaction $transaction)
    {
        $transaction->update(['status' => 'paid']);
        return back()->with('success', 'Transaksi disetujui');
    }
}
