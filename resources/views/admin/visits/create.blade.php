@extends('layouts.admin')

@section('content')
    <div class="max-w-xl mx-auto">
        <div class="mb-6 flex items-center gap-4">
            <a href="{{ route('admin.visits.index') }}"
                class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-gym-primary transition-all">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <h4 class="text-xl font-bold text-slate-800">Quick Absen Member</h4>
        </div>
        @if(session('success'))
            <div
                class="mb-6 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-2xl animate-in fade-in slide-in-from-top-4 duration-300">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div
                class="mb-6 flex items-center gap-3 p-4 bg-rose-50 border border-rose-100 text-rose-600 rounded-2xl animate-in fade-in slide-in-from-top-4 duration-300">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
                <span class="text-sm font-medium">{{ session('error') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-8">
                <form method="POST" action="{{ route('admin.visits.store') }}" class="space-y-6">
                    @csrf

                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Pilih
                            Member</label>
                        <div class="relative">
                            <div
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="search" class="w-5 h-5"></i>
                            </div>
                            <select name="member_id"
                                class="w-full pl-11 pr-10 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-gym-primary outline-none appearance-none transition-all text-sm font-bold text-slate-700"
                                required>
                                <option value="">Cari nama member...</option>
                                @foreach($members as $m)
                                    <option value="{{ $m->id }}">{{ $m->name }} — {{ $m->phone }}</option>
                                @endforeach
                            </select>
                            <div
                                class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label
                                class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 text-nowrap">Tanggal
                                Absen</label>
                            <div class="relative">
                                <input type="date" name="visit_date"
                                    class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-gym-primary outline-none transition-all text-sm font-medium"
                                    value="{{ \Carbon\Carbon::today()->toDateString() }}" required>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label
                                class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Keterangan</label>
                            <select name="status"
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-gym-primary outline-none transition-all text-sm font-bold text-slate-700">
                                <option value="hadir">Hadir</option>
                                <option value="tidak_hadir">Tidak Hadir</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="w-full py-4 bg-gym-primary text-white rounded-2xl font-bold shadow-lg shadow-blue-500/30 hover:bg-blue-600 hover:shadow-blue-500/40 transition-all flex items-center justify-center gap-2">
                            <i data-lucide="check-circle" class="w-5 h-5"></i>
                            Catat Kehadiran
                        </button>
                        <p class="text-center text-slate-400 text-[11px] mt-4">Sistem akan mencatat waktu kedatangan secara
                            otomatis.</p>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection