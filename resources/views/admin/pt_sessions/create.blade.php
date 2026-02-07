@extends('layouts.admin')

@section('content')
{{-- Library Select2 & Custom CSS --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        height: 48px;
        padding: 8px 12px;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 48px; }
    .select2-dropdown { border: 1px solid #e2e8f0; border-radius: 1rem; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
</style>

<div class="max-w-12xl mx-auto">
    <div class="mb-6 flex items-center gap-4">
        <div class="p-3 bg-amber-500 text-white rounded-2xl shadow-lg shadow-amber-500/20">
            <i data-lucide="dumbbell" class="w-6 h-6"></i>
        </div>
        <div>
            <h4 class="text-xl font-bold text-slate-800">Latihan PT / Potong Kuota</h4>
            <p class="text-sm text-slate-500">Pencatatan sesi latihan untuk mengurangi kuota aktif member.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-2xl animate-in fade-in duration-300">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div class="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-600 rounded-2xl animate-in shake">
            <div class="flex items-center gap-2 mb-2 font-bold uppercase text-[10px] tracking-widest">
                <i data-lucide="alert-circle" class="w-4 h-4"></i> Galat Input
            </div>
            <ul class="text-sm space-y-1 ml-6 list-disc">
                @if(session('error')) <li>{{ session('error') }}</li> @endif
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <form method="POST" action="{{ route('admin.pt_sessions.store') }}" class="p-8 space-y-6">
            @csrf

            <div class="space-y-2">
                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Member & Sisa Kuota</label>
                <div class="relative group">
                    <select name="member_pt_id" class="select2-search w-full" required>
                        <option value="">-- Pilih Member --</option>
                        @foreach($activeMembers as $item)
                            <option value="{{ $item->id }}" {{ (isset($selectedId) && $selectedId == $item->id) ? 'selected' : '' }}>
                                {{ $item->member->name }} — (Sisa: {{ $item->remaining_sessions }} Sesi)
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 text-nowrap">Instruktur Pendamping</label>
                <div class="relative group">
                    <select name="instructor_id" class="select2-search w-full" required>
                        <option value="">-- Pilih Instruktur --</option>
                        @foreach($instructors as $i)
                            <option value="{{ $i->id }}">{{ $i->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Tanggal Latihan</label>
                    <div class="relative">
                        <input type="date" name="session_date" 
                               class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 outline-none transition-all text-sm font-medium"
                               value="{{ \Carbon\Carbon::today()->toDateString() }}" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Sesi Yang Digunakan</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="minus-circle" class="w-4 h-4 text-rose-400"></i>
                        </div>
                        <input type="number" name="used_session" 
                               class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 outline-none transition-all text-sm font-bold text-slate-700" 
                               value="1" min="1" required>
                    </div>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-slate-800 text-white rounded-2xl font-bold shadow-lg shadow-slate-800/20 hover:bg-slate-900 transition-all flex items-center justify-center gap-2 uppercase tracking-widest text-sm">
                    <i data-lucide="check-square" class="w-5 h-5"></i>
                    Simpan & Potong Sesi
                </button>
                <p class="text-center text-[10px] text-slate-400 mt-4 flex items-center justify-center gap-1 italic">
                    <i data-lucide="info" class="w-3 h-3"></i> 
                    Tindakan ini tidak dapat dibatalkan secara otomatis.
                </p>
            </div>
        </form>
    </div>
</div>

{{-- Script Select2 --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
        $('.select2-search').select2();

        @if(request()->has('member_pt_id'))
            $('select[name="instructor_id"]').select2('open');
        @endif
    });
</script>
@endsection