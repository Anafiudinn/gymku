<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Visit;
use Carbon\Carbon;

class VisitController extends Controller
{
    public function index()
    {
        return view('admin.visits.index', [
            'visits' => Visit::with('member')->latest()->get()
        ]);
    }
    public function create()
    {
        return view('admin.visits.create', [
            'members' => Member::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'nullable|exists:members,id',
            'name' => 'nullable|string',
        ]);

        Visit::create([
            'member_id' => $request->member_id,
            'visit_date' => Carbon::today(),
        ]);

        return redirect()->route('admin.visits.index')->with('success', 'Kehadiran tercatat');

    }
    // DELETE VISIT
    public function destroy(Visit $visit)
    {
        $visit->delete();
        return back()->with('success', 'Kehadiran berhasil dihapus');
    }
}
