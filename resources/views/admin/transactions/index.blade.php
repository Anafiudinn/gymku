@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h4 class="text-xl font-bold text-slate-800">Riwayat Transaksi</h4>
            <p class="text-sm text-slate-500">Monitor seluruh arus kas masuk dari member dan tamu.</p>
        </div>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm mb-6">
        <form action="{{ route('admin.transactions.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-gym-primary outline-none transition-all"
                    placeholder="Cari Nama, Kode, atau WA...">
            </div>

            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                </div>
                <input type="date" name="date" value="{{ request('date') }}"
                    class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-gym-primary outline-none transition-all">
            </div>

            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 bg-gym-primary text-white rounded-xl text-sm font-bold hover:bg-blue-600 transition-all flex items-center justify-center gap-2">
                    Filter
                </button>
                <a href="{{ route('admin.transactions.index') }}"
                    class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-sm font-bold hover:bg-slate-200 transition-all flex items-center justify-center">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Waktu</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Kode Transaksi</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Member</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Jenis</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Type Paket</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">
                            Metode</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">
                            Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($transactions as $trx)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span
                                        class="text-xs font-bold text-slate-700">{{ $trx->created_at->format('d M Y') }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $trx->created_at->format('H:i') }} WIB</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-slate-600">
                                {{ $trx->transaction_code }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span
                                        class="text-sm font-semibold text-slate-700 leading-tight">{{ $trx->member->name ?? 'Tamu Umum' }}</span>
                                    <span
                                        class="text-[10px] text-blue-500 font-medium">{{ $trx->member->member_code ?? 'GUEST' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-1 rounded text-[10px] font-extrabold {{ $trx->type == 'membership' ? 'bg-purple-50 text-purple-600' : 'bg-blue-50 text-blue-600' }} border border-current opacity-80 uppercase">
                                    {{ $trx->type }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    {{-- Ambil data package dari attribute yang kita buat di Model --}}
                                    @php $package = $trx->package; @endphp

                                    @if($trx->type == 'daily')
                                        <span class="text-sm font-medium text-slate-700">Harian / Visit</span>
                                        <span class="text-[10px] text-slate-400 font-bold uppercase">Tanpa Paket</span>

                                    @elseif($trx->type == 'membership' && $package)
                                        <span class="text-[10px] text-purple-600 font-extrabold uppercase tracking-tight">
                                            {{-- Hitung hari ke bulan: 30 hari = 1 Bulan, 90 hari = 3 Bulan --}}
                                            {{ $package->duration_days / 30 }} Bulan
                                        </span>

                                    @elseif($trx->type == 'pt' && $package)
                                        <span class="text-[10px] text-blue-600 font-extrabold uppercase tracking-tight">
                                            {{ $package->total_sessions }} Sesi PT
                                        </span>

                                    @else
                                        <span class="text-sm font-medium text-slate-400 italic">Data Paket Hilang</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-slate-800">Rp
                                    {{ number_format($trx->total_amount, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-[11px] font-bold text-slate-500 bg-slate-100 px-2 py-1 rounded">
                                    {{ strtoupper($trx->payment_method) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">
                                    <span class="w-1 h-1 rounded-full bg-emerald-500"></span>
                                    {{ strtoupper($trx->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center opacity-40">
                                    <i data-lucide="search-x" class="w-12 h-12 mb-2"></i>
                                    <p class="text-sm font-medium">Tidak ada transaksi ditemukan</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection