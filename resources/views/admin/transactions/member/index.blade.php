@extends('layouts.admin')

@section('content')
<div class="max-w-12xl mx-auto">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h4 class="text-2xl font-bold text-slate-800">Riwayat Transaksi Member</h4>
            <p class="text-sm text-slate-500">Daftar seluruh transaksi onsite (Membership & PT).</p>
        </div>
        <a href="{{ route('admin.transactions.member.create') }}" 
           class="flex items-center justify-center gap-2 px-5 py-3 bg-blue-600 text-white rounded-2xl font-bold shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-all text-sm">
            <i data-lucide="plus-circle" class="w-5 h-5"></i>
            TRANSAKSI BARU
        </a>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="mb-6 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-2xl animate-in slide-in-from-top-4 duration-300">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Tabel Card --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Tanggal & Kode</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Member</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Layanan</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Total</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Metode</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($transactions as $trx)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-slate-700">{{ $trx->created_at->format('d M Y') }}</div>
                            <div class="text-[10px] text-slate-400 font-mono uppercase">{{ $trx->transaction_code }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-slate-700">{{ $trx->member->name ?? 'Guest' }}</div>
                            <div class="text-xs text-slate-500">{{ $trx->member->phone ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($trx->type === 'membership')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-[10px] font-bold uppercase">
                                    <i data-lucide="shield-check" class="w-3 h-3"></i> Membership
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-purple-50 text-purple-600 text-[10px] font-bold uppercase">
                                    <i data-lucide="user-check" class="w-3 h-3"></i> Personal Trainer
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-slate-700">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-[10px] font-bold text-slate-500 uppercase px-2 py-1 border border-slate-200 rounded-lg">
                                {{ $trx->payment_method }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($trx->status === 'paid')
                                <span class="flex items-center gap-1 text-emerald-600 text-xs font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> PAID
                                </span>
                            @else
                                <span class="flex items-center gap-1 text-amber-500 text-xs font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> {{ strtoupper($trx->status) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('admin.transactions.member.edit', $trx->id) }}" 
                                   class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all" title="Edit Transaksi">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </a>
                                {{-- Tombol Hapus --}}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <i data-lucide="inbox" class="w-12 h-12 text-slate-200 mb-2"></i>
                                <p class="text-slate-400 text-sm">Belum ada data transaksi hari ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($transactions->hasPages())
        <div class="px-6 py-4 border-t border-slate-50">
            {{ $transactions->links() }}
        </div>
        @endif
    </div>
</div>
@endsection