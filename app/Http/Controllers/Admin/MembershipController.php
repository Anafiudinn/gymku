<?php

namespace App\Http\Controllers\Admin;

use App\Models\Membership;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MembershipController extends Controller
{
    public function activate($transaction)
{
    Membership::where('member_id', $transaction->member_id)
        ->update(['is_active' => false]);

    Membership::create([
        'member_id' => $transaction->member_id,
        'package_id' => $transaction->package_id,
        'start_date' => now(),
        'end_date' => now()->addDays(30),
        'is_active' => true
    ]);
}
}
