@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h4 class="text-2xl font-bold text-slate-800">Edit Transaksi</h4>
        <p class="text-sm text-slate-500">Sesuaikan status pembayaran atau metode bayar untuk invoice ini.</p>
    </div>

    <form method="POST" action="{{ route('admin.transactions.member.update', $transaction->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                {{-- INFO TRANSAKSI (READ ONLY) --}}
                <div class="space-y-4">
                    <h5 class="font-bold uppercase text-[11px] tracking-widest text-slate-400 mb-4">Detail Invoice</h5>
                    
                    <div>
                        <label class="text-xs font-bold text-slate-400 uppercase ml-1">Kode Transaksi</label>
                        <input type="text" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-mono text-slate-500" value="{{ $transaction->transaction_code }}" readonly>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-slate-400 uppercase ml-1">Nama Member</label>
                        <input type="text" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm text-slate-500" value="{{ $transaction->member->name }}" readonly>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-slate-400 uppercase ml-1">Total Tagihan</label>
                        <input type="text" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-bold text-slate-700" value="Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}" readonly>
                    </div>
                </div>

                {{-- FORM EDIT --}}
                <div class="space-y-6">
                    <h5 class="font-bold uppercase text-[11px] tracking-widest text-blue-500 mb-4">Aksi Update</h5>

                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700">Metode Pembayaran</label>
                        <select name="payment_method" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-sm font-medium" required>
                            <option value="cash" {{ $transaction->payment_method == 'cash' ? 'selected' : '' }}>CASH</option>
                            <option value="debit" {{ $transaction->payment_method == 'debit' ? 'selected' : '' }}>DEBIT</option>
                            <option value="transfer" {{ $transaction->payment_method == 'transfer' ? 'selected' : '' }}>TRANSFER</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700">Status Pembayaran</label>
                        <select name="status" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-sm font-medium" required>
                            <option value="paid" class="text-emerald-600" {{ $transaction->status == 'paid' ? 'selected' : '' }}>PAID (Lunas)</option>
                            <option value="pending" class="text-amber-500" {{ $transaction->status == 'pending' ? 'selected' : '' }}>PENDING</option>
                            <option value="rejected" class="text-rose-500" {{ $transaction->status == 'rejected' ? 'selected' : '' }}>REJECTED</option>
                        </select>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full py-4 bg-blue-600 text-white rounded-2xl font-bold shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-all flex items-center justify-center gap-2 uppercase tracking-widest text-sm">
                            <i data-lucide="save" class="w-5 h-5"></i>
                            Update Transaksi
                        </button>
                        <a href="{{ route('admin.transactions.member.index') }}" class="block text-center mt-4 text-xs font-bold text-slate-400 hover:text-slate-600 transition-colors uppercase tracking-widest">Kembali ke List</a>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection