@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('admin.instructors.index') }}" class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-gym-primary transition-all">
            <i data-lucide="chevron-left" class="w-5 h-5"></i>
        </a>
        <h4 class="text-xl font-bold text-slate-800">Edit Instruktur</h4>
    </div>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">
        <form method="POST" action="{{ route('admin.instructors.update', $instructor->id) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider ml-1">Nama Lengkap</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-gym-primary transition-colors">
                        <i data-lucide="user" class="w-5 h-5"></i>
                    </div>
                    <input type="text" name="name" 
                           class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-gym-primary outline-none transition-all text-sm font-medium"
                           value="{{ $instructor->name }}" required>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider ml-1">Nomor WhatsApp</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-gym-primary transition-colors">
                        <i data-lucide="smartphone" class="w-5 h-5"></i>
                    </div>
                    <input type="text" name="phone" 
                           class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-gym-primary outline-none transition-all text-sm font-medium"
                           value="{{ $instructor->phone }}">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider ml-1">Status Keaktifan</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-gym-primary transition-colors">
                        <i data-lucide="activity" class="w-5 h-5"></i>
                    </div>
                    <select name="status" class="w-full pl-11 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-gym-primary outline-none appearance-none transition-all text-sm font-medium">
                        <option value="active" {{ $instructor->status === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ $instructor->status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                    </div>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-gym-primary text-white rounded-2xl font-bold shadow-lg shadow-blue-500/30 hover:bg-blue-600 hover:shadow-blue-500/40 transition-all flex items-center justify-center gap-2">
                    <i data-lucide="save" class="w-5 h-5"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection