<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::latest()->get();

        return view('admin.members.index', compact('members'));
    }

    public function show(Member $member)
    {
        $transactions = $member->transactions()->latest()->get();

        return view('admin.members.show', compact('member', 'transactions'));
    }
}
