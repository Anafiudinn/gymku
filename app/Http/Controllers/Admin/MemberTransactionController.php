<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Member;
use App\Models\Membership;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\MembershipPackage;
use App\Models\PtPackage;
use App\Models\MemberPt;
use App\Http\Controllers\Controller;

class MemberTransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('member')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.transactions.member.index', compact('transactions'));
    }

    /* ==============================
     * FORM TRANSAKSI
     * ============================== */
    public function create()
    {
        return view('admin.transactions.member.create', [
            'members'            => Member::all(),
            'membershipPackages' => MembershipPackage::all(),
            'ptPackages'         => PtPackage::all(),
        ]);
    }


    /* ==============================
     * SIMPAN TRANSAKSI
     * ============================== */
    public function store(Request $request)
    {


        $this->validateBase($request);

        DB::transaction(function () use ($request) {

            $member = $this->resolveMember($request);

            if ($request->member_type === 'baru' && $request->type !== 'membership') {
                return back()->withErrors('Member baru wajib beli membership terlebih dahulu');
            }

            if ($request->type === 'membership') {
                $this->processMembership($request, $member);
            }

            if ($request->type === 'pt') {
                $this->processPt($request, $member);
            }
        });

        return back()->with('success', 'Transaksi berhasil diproses');
    }

    /* ==============================
     * VALIDATION
     * ============================== */
    private function validateBase(Request $request)
    {
        $request->validate([
            'member_type'     => 'required|in:baru,lama',
            'type'            => 'required|in:membership,pt',
            'payment_method'  => 'required|in:cash,debit,transfer'
        ]);

        if ($request->type === 'membership') {
            $request->validate([
                'membership_package_id' => 'required|exists:membership_packages,id'
            ]);
        }

        if ($request->type === 'pt') {
            $request->validate([
                'pt_package_id' => 'required|exists:pt_packages,id'
            ]);
        }
    }

    /* ==============================
     * MEMBER HANDLER
     * ============================== */
    private function resolveMember(Request $request): Member
    {
        if ($request->member_type === 'baru') {
            return Member::create([
                'member_code' => 'MBR-' . time(),
                'name'        => $request->name,
                'phone'       => $request->phone,
                'email'       => $request->email,
                'status'      => 'active'
            ]);
        }

        return Member::findOrFail($request->member_id);
    }

    /* ==============================
     * MEMBERSHIP LOGIC
     * ============================== */
    private function processMembership(Request $request, Member $member)
    {
        $package = MembershipPackage::findOrFail(
            $request->membership_package_id,
        );
        $today   = Carbon::today();

        $activeMembership = Membership::where('member_id', $member->id)
            ->where('is_active', 1)
            ->first();

        // tentukan start date
        if ($activeMembership && $activeMembership->end_date >= $today) {
            $startDate = Carbon::parse($activeMembership->end_date);
            $activeMembership->update(['is_active' => 0]);
        } else {
            $startDate = $today;
        }

        $endDate = (clone $startDate)->addDays($package->duration_days);

        Membership::create([
            'member_id' => $member->id,
            'package_id' => $package->id,
            'start_date' => $startDate,
            'end_date'  => $endDate,
            'is_active' => 1
        ]);

        $this->createTransaction(
            member: $member,
            type: 'membership',
            packageId: $package->id,
            amount: $package->price,
            paymentMethod: $request->payment_method
        );
    }

    /* ==============================
     * PT LOGIC
     * ============================== */
    private function processPt(Request $request, Member $member)
    {
        $package  = PtPackage::findOrFail($request->pt_package_id);
        $sessions = (int) $package->total_sessions;

        $memberPt = MemberPt::firstOrCreate(
            ['member_id' => $member->id],
            [
                'pt_package_id'      => $package->id,
                'remaining_sessions' => 0,
            ]
        );

        // 🔥 AKUMULASI
        $memberPt->remaining_sessions += $sessions;
        $memberPt->pt_package_id = $package->id;
        $memberPt->save();

        $this->createTransaction(
            member: $member,
            type: 'pt',
            packageId: $package->id,
            amount: $package->price,
            paymentMethod: $request->payment_method
        );
    }

    /* ==============================
     * TRANSACTION CREATOR
     * ============================== */
    private function createTransaction(
        Member $member,
        string $type,
        int $packageId,
        int $amount,
        string $paymentMethod
    ) {
        Transaction::create([
            'transaction_code' => 'TRX-' . time(),
            'member_id'        => $member->id,
            'type'             => $type,
            'package_id'       => $packageId,
            'source'           => 'onsite',
            'total_amount'     => $amount,
            'payment_method'   => $paymentMethod,
            'status'           => 'paid'
        ]);
    }

  public function edit(Transaction $transaction)
    {
        // Eager load member agar nama member muncul di view
        $transaction->load('member');
        
        return view('admin.transactions.member.edit', compact('transaction'));
    }

  public function update(Request $request, Transaction $transaction)
{
    $request->validate([
        'payment_method' => 'required|in:cash,debit,transfer',
        'status'         => 'required|in:paid,pending,cancelled',
    ]);

    DB::transaction(function () use ($request, $transaction) {
        // LOGIKA PENTING: Jika status berubah jadi Cancelled (Reject)
        if ($request->status === 'cancelled' && $transaction->status !== 'cancelled') {
            
            if ($transaction->type === 'membership') {
                // 1. Cari membership yang dibuat dari transaksi ini
                // Kita cari yang member_id-nya sama dan package_id-nya sama
                $membership = Membership::where('member_id', $transaction->member_id)
                    ->where('package_id', $transaction->package_id)
                    ->whereDate('created_at', $transaction->created_at) // Cari di tanggal yang sama
                    ->latest()
                    ->first();

                if ($membership) {
                    $membership->delete(); // HAPUS MASA AKTIFNYA

                    // 2. Cari membership sebelumnya untuk diaktifkan kembali
                    $prev = Membership::where('member_id', $transaction->member_id)
                        ->latest()
                        ->first();
                    
                    if ($prev) {
                        $prev->update(['is_active' => 1]);
                    }
                }
            }

            if ($transaction->type === 'pt') {
                // Kurangi sisa sesi PT
                $package = PtPackage::find($transaction->package_id);
                $memberPt = MemberPt::where('member_id', $transaction->member_id)->first();
                if ($memberPt && $package) {
                    $memberPt->remaining_sessions -= $package->total_sessions;
                    if ($memberPt->remaining_sessions < 0) $memberPt->remaining_sessions = 0;
                    $memberPt->save();
                }
            }
        }

        // Terakhir, update status transaksinya
        $transaction->update([
            'payment_method' => $request->payment_method,
            'status'         => $request->status,
        ]);
    });

    return redirect()->route('admin.transactions.member.index')
        ->with('success', 'Transaksi diperbarui dan hak akses member telah disesuaikan.');
}
}