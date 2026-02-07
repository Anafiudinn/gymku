<?php

namespace App\Http\Controllers\Admin;

use App\Models\Member;
use App\Models\MemberPt;
use App\Models\PtSession;
use App\Models\Instructors;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use App\Models\Instructor; // Pastikan nama model singular
use Illuminate\Support\Facades\DB; // Tambahkan ini untuk Transaction

class PtSessionController extends Controller
{

public function index()
{
    // Gunakan Model PtSession, jangan pakai Session (Facade Laravel)
    // Eager load 'memberPt.member' agar bisa ambil nama member tanpa lemot
    $memberQuotas = MemberPt::with(['member', 'ptPackage'])
        ->where('remaining_sessions', '>', 0)
        ->latest()
        ->get();

    return view('admin.pt_sessions.index', compact('memberQuotas'));
}
   public function create(Request $request) // Tambahkan Request
{
    $activeMembers = MemberPt::with('member')
        ->where('remaining_sessions', '>', 0)
        ->get();

    $instructors = Instructors::all();

    // Ambil ID dari URL (misal: ?member_pt_id=1)
    $selectedId = $request->query('member_pt_id');

    return view('admin.pt_sessions.create', compact('activeMembers', 'instructors', 'selectedId'));
}

    public function store(Request $request)
    {
        $request->validate([
            'member_pt_id'  => 'required|exists:member_pt,id', // Sesuai DB
            'instructor_id' => 'required|exists:instructors,id',
            'session_date'  => 'required|date',
            'used_session'  => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            // 1. Ambil data Paket PT Member
            $memberPt = MemberPt::find($request->member_pt_id);

            // 2. Cek kuota (Gunakan remaining_sessions pakai S)
            if ($memberPt->remaining_sessions < $request->used_session) {
                return back()->with('error', 'Sisa sesi tidak cukup. Sisa: ' . $memberPt->remaining_sessions);
            }

            // 3. Potong Kuota
            $memberPt->decrement('remaining_sessions', $request->used_session);

            // 4. Simpan ke pt_sessions (Gunakan member_pt_id sesuai DB kamu)
            PtSession::create([
                'member_pt_id'  => $request->member_pt_id,
                'instructor_id' => $request->instructor_id,
                'session_date'  => $request->session_date,
                'used_session'  => $request->used_session, // Pastikan field ini ada di DB atau sesuaikan
                'notes'         => $request->notes ?? '-'
            ]);

            DB::commit();
            return back()->with('success', 'Berhasil potong kuota!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }
}
