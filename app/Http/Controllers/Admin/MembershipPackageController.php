<?php

namespace App\Http\Controllers\Admin;

use App\Models\MembershipPackage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MembershipPackageController extends Controller
{
    public function index()
    {
        return view('admin.packages.membership.index', [
            'packages' => MembershipPackage::latest()->get()
        ]);
    }

    public function create()
    {
        return view('admin.packages.membership.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'duration_days' => 'required|numeric',
            'price' => 'required|numeric',
        ]);

        MembershipPackage::create($request->all());

        return redirect()->route('admin.membership-packages.index')
            ->with('success', 'Paket membership berhasil ditambahkan');
    }

    public function edit(MembershipPackage $membershipPackage)
    {
        return view('admin.packages.membership.edit', compact('membershipPackage'));
    }

    public function update(Request $request, MembershipPackage $membershipPackage)
    {
        $request->validate([
            'name' => 'required',
            'duration_days' => 'required|numeric',
            'price' => 'required|numeric',
        ]);

        $membershipPackage->update($request->all());

        return redirect()->route('admin.membership-packages.index')
            ->with('success', 'Paket membership diperbarui');
    }

    public function destroy(MembershipPackage $membershipPackage)
    {
        $membershipPackage->delete();
        return back()->with('success', 'Paket dihapus');
    }
}
