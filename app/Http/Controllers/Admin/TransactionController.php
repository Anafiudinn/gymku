<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// model
use App\Models\Member;
use App\Models\Transaction;
use App\Models\Membership;
use App\Models\MembershipPackage;
use App\Models\PtPackage;
use App\Models\MemberPt;
use App\Models\Visit;

class TransactionController extends Controller
{
    // TAMPILKAN FORM
    public function index(Request $request)
    {
        $query = Transaction::with('member');

        // Filter Search (Nama, memberCode, WA, transaction code)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('member', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('member_code', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            })->orWhere('transaction_code', 'like', "%{$search}%");
        }

        // Filter Tanggal
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        

        $transactions = $query->orderByDesc('created_at')->get();

        return view('admin.transactions.index', compact('transactions'));
    }
}
