<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instructors;
use Illuminate\Http\Request;
use App\Models\Instructor;

class InstructorController extends Controller
{
    public function index()
    {
        $instructors = Instructors::all();
        return view('admin.instructors.index', compact('instructors'));
    }

    public function create()
    {
        return view('admin.instructors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        Instructors::create($request->all());
        return redirect()->route('admin.instructors.index')->with('success', 'Instruktur berhasil ditambahkan');
    }

    public function show(Instructors $instructor)
    {
        return view('admin.instructors.show', compact('instructor'));
    }

    public function edit(Instructors $instructor)
    {
        return view('admin.instructors.edit', compact('instructor'));
    }

    public function update(Request $request, Instructors $instructor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|string|in:active,inactive',
        ]);

        $instructor->update($request->all());
        return redirect()->route('admin.instructors.index')->with('success', 'Instruktur berhasil diperbarui');
    }

    public function destroy(Instructors $instructor)
    {
        $instructor->delete();
        return redirect()->route('admin.instructors.index')->with('success', 'Instruktur berhasil dihapus');
    }
}
