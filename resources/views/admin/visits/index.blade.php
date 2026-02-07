@extends('layouts.admin')

@section('content')
<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h4 class="text-xl font-bold text-slate-800">Log Kunjungan Member</h4>
        <p class="text-sm text-slate-500">Pantau siapa saja yang berlatih di gym hari ini.</p>
    </div>
    <a href="{{ route('admin.visits.create') }}" class="flex items-center justify-center gap-2 px-5 py-2.5 bg-gym-primary text-white rounded-xl text-sm font-bold shadow-lg shadow-blue-500/20 hover:bg-blue-600 transition-all group">
        <i data-lucide="zap" class="w-4 h-4 fill-current group-hover:scale-110 transition-transform"></i>
        Quick Absen
    </a>
</div>

@if(session('success'))
<div class="mb-6 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-2xl animate-in fade-in slide-in-from-top-4 duration-300">
    <i data-lucide="check-circle" class="w-5 h-5"></i>
    <span class="text-sm font-medium">{{ session('success') }}</span>
</div>
@endif

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest w-16">No</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Waktu Kunjungan</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Informasi Member</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Member Code</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">Status</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($visits as $visit)
                <tr class="hover:bg-slate-50/80 transition-colors group">
                    <td class="px-6 py-4 text-sm text-slate-400 font-medium">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="text-sm font-semibold text-slate-700">
                                {{ \Carbon\Carbon::parse($visit->visit_date)->format('d M Y') }}
                            </span>
                            <span class="text-[11px] text-slate-400">
                                {{ \Carbon\Carbon::parse($visit->created_at)->format('H:i') }} WIB
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 font-bold text-xs group-hover:bg-blue-50 group-hover:text-gym-primary transition-colors">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-slate-700">{{ $visit->member->name ?? '-' }}</span>
                                <span class="text-xs text-slate-400">{{ $visit->member->phone ?? '' }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-slate-600">
                        {{ $visit->member->member_code ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Hadir
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <form method="POST" action="{{ route('admin.visits.destroy', $visit->id) }}" onsubmit="return confirm('Yakin ingin menghapus data kunjungan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-20 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="p-4 bg-slate-50 rounded-full mb-3 text-slate-300">
                                <i data-lucide="calendar-x" class="w-10 h-10"></i>
                            </div>
                            <h5 class="text-sm font-bold text-slate-600">Belum ada data kunjungan</h5>
                            <p class="text-xs text-slate-400 mt-1">Gunakan tombol Quick Absen untuk mencatat kehadiran.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection