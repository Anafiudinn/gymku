@extends('layouts.admin')

@section('content')
<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h4 class="text-xl font-bold text-slate-800">Manajemen Instruktur</h4>
        <p class="text-sm text-slate-500">Daftar pelatih profesional yang terdaftar di sistem.</p>
    </div>
    <a href="{{ route('admin.instructors.create') }}" class="flex items-center justify-center gap-2 px-4 py-2 bg-gym-primary text-white rounded-xl text-sm font-semibold shadow-lg shadow-blue-500/20 hover:bg-blue-600 transition-all">
        <i data-lucide="plus-circle" class="w-4 h-4"></i>
        Tambah Instruktur
    </a>
</div>

@if(session('success'))
<div class="mb-6 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-2xl shadow-sm">
    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
    <span class="text-sm font-medium">{{ session('success') }}</span>
</div>
@endif

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Instruktur</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Kontak</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest text-center">Status</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($instructors as $ins)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-gym-primary font-bold">
                                {{ strtoupper(substr($ins->name, 0, 1)) }}
                            </div>
                            <span class="text-sm font-semibold text-slate-700">{{ $ins->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600">
                        <div class="flex items-center gap-2">
                            <i data-lucide="message-square" class="w-4 h-4 text-slate-300"></i>
                            {{ $ins->phone ?? '-' }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($ins->is_active)
                            <span class="px-3 py-1 text-[10px] font-bold bg-emerald-100 text-emerald-600 rounded-full uppercase">Aktif</span>
                        @else
                            <span class="px-3 py-1 text-[10px] font-bold bg-slate-100 text-slate-500 rounded-full uppercase">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.instructors.edit', $ins->id) }}" class="p-2 text-amber-500 hover:bg-amber-50 rounded-lg transition-colors" title="Edit">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.instructors.destroy', $ins->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors" onclick="return confirm('Hapus instruktur ini?')" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection