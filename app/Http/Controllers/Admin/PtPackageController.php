<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PtPackage;

class PtPackageController extends Controller
{
    public function index()
    {
        return view('admin.packages.pt.index', [
            'packages' => PtPackage::latest()->get()
        ]);
    }

    public function create()
    {
        return view('admin.packages.pt.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'total_sessions' => 'required|numeric',
            'price' => 'required|numeric',
        ]);

        PtPackage::create($request->all());

        return redirect()->route('admin.pt-packages.index')
            ->with('success', 'Paket PT ditambahkan');
    }

    public function edit(PtPackage $ptPackage)
    {
        return view('admin.packages.pt.edit', compact('ptPackage'));
    }

    public function update(Request $request, PtPackage $ptPackage)
    {
        $request->validate([
            'name' => 'required',
            'total_sessions' => 'required|numeric',
            'price' => 'required|numeric',
        ]);

        $ptPackage->update($request->all());

        return redirect()->route('admin.pt-packages.index')
            ->with('success', 'Paket PT diperbarui');
    }

    public function destroy(PtPackage $ptPackage)
    {
        $ptPackage->delete();
        return back()->with('success', 'Paket dihapus');
    }
}

