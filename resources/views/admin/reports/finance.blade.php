@extends('layouts.admin')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h4 class="text-2xl font-bold text-slate-800">Laporan Keuangan</h4>
        <p class="text-sm text-slate-500">Rekapitulasi pendapatan berdasarkan periode dan jenis layanan.</p>
    </div>
    
    <form method="GET" class="flex flex-wrap items-center gap-3 bg-white p-2 rounded-2xl border border-slate-100 shadow-sm">
        <div class="flex items-center gap-2 px-3 py-2 bg-slate-50 rounded-xl border border-slate-200">
            <i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i>
            <input type="date" name="start_date" value="{{ $start }}" class="bg-transparent border-none text-xs font-bold focus:ring-0 text-slate-600 outline-none">
            <span class="text-slate-300">to</span>
            <input type="date" name="end_date" value="{{ $end }}" class="bg-transparent border-none text-xs font-bold focus:ring-0 text-slate-600 outline-none">
        </div>
        <button type="submit" class="px-5 py-2.5 bg-gym-primary text-white rounded-xl text-sm font-bold hover:bg-blue-600 transition-all shadow-md shadow-blue-500/20">
            Filter Data
        </button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-gradient-to-br from-blue-600 to-blue-700 p-6 rounded-3xl shadow-xl shadow-blue-500/20 text-white relative overflow-hidden">
        <i data-lucide="wallet" class="absolute -right-4 -bottom-4 w-24 h-24 opacity-10"></i>
        <p class="text-[10px] font-bold uppercase tracking-widest opacity-80">Total Pendapatan</p>
        <h2 class="text-2xl font-black mt-1">Rp {{ number_format($total) }}</h2>
        <div class="mt-4 flex items-center gap-2 text-[10px] bg-white/20 w-fit px-2 py-1 rounded-lg">
            <span class="font-bold">Gross Revenue</span>
        </div>
    </div>

    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="w-10 h-10 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center mb-4">
            <i data-lucide="users" class="w-5 h-5"></i>
        </div>
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Membership</p>
        <h2 class="text-xl font-bold text-slate-800 mt-1">Rp {{ number_format($membership) }}</h2>
    </div>

    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center mb-4">
            <i data-lucide="award" class="w-5 h-5"></i>
        </div>
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Personal Trainer</p>
        <h2 class="text-xl font-bold text-slate-800 mt-1">Rp {{ number_format($pt) }}</h2>
    </div>

    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-4">
            <i data-lucide="zap" class="w-5 h-5"></i>
        </div>
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Visit Harian</p>
        <h2 class="text-xl font-bold text-slate-800 mt-1">Rp {{ number_format($daily) }}</h2>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-1 space-y-4">
        <h5 class="text-sm font-bold text-slate-800 flex items-center gap-2">
            <i data-lucide="credit-card" class="w-4 h-4"></i> Metode Pembayaran
        </h5>
        <div class="bg-white rounded-3xl border border-slate-100 p-6 space-y-4 shadow-sm">
            @foreach($byPayment as $p)
            <div class="flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </div>
                    <span class="text-sm font-bold text-slate-600 uppercase">{{ $p->payment_method }}</span>
                </div>
                <span class="text-sm font-black text-slate-800 italic">Rp {{ number_format($p->total) }}</span>
            </div>
            @if(!$loop->last) <hr class="border-slate-50"> @endif
            @endforeach
        </div>
    </div>

    <div class="lg:col-span-2 space-y-4">
        <h5 class="text-sm font-bold text-slate-800 flex items-center gap-2">
            <i data-lucide="list" class="w-4 h-4"></i> Detail Transaksi
        </h5>
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-[10px] uppercase tracking-widest font-bold text-slate-400">
                            <th class="px-6 py-4">Kode</th>
                            <th class="px-6 py-4">Layanan</th>
                            <th class="px-6 py-4">Metode</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($transactions as $t)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold text-blue-600 italic">{{ $t->transaction_code }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $t->created_at->format('d/m/Y') }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-[10px] font-black uppercase px-2 py-1 rounded bg-slate-100 text-slate-600">
                                    {{ $t->type }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs font-medium text-slate-500 uppercase italic">
                                {{ $t->payment_method }}
                            </td>
                            <td class="px-6 py-4">
                                @if($t->status == 'paid')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Lunas
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Belum Lunas
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-sm font-bold text-slate-800">Rp {{ number_format($t->total_amount) }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection