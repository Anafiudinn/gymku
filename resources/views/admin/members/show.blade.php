@extends('layouts.admin')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.members.index') }}" class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-gym-primary hover:border-blue-200 transition-all shadow-sm">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h4 class="text-xl font-bold text-slate-800">Detail Profil Member</h4>
            <p class="text-sm text-slate-500">Informasi lengkap dan riwayat aktivitas member.</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="h-24 bg-gradient-to-r from-gym-sidebar to-blue-600"></div>
            <div class="px-6 pb-6 -mt-12">
               <div class="relative -mt-12 mb-4">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=3b82f6&color=fff&size=128" 
                         class="w-24 h-24 rounded-2xl border-4 border-white shadow-md mx-auto object-cover" alt="Profile">
                    <div class="absolute bottom-0 right-1/2 translate-x-12 translate-y-1">
                        @if($member->activeMembership)
                            <span class="flex h-4 w-4 rounded-full bg-emerald-500 border-2 border-white"></span>
                        @else
                            <span class="flex h-4 w-4 rounded-full bg-rose-500 border-2 border-white"></span>
                        @endif
                    </div>
                </div>
                <div class="bg-slate-100 rounded-lg p-2 text-center">
                    <span class="text-xl font-mono text-slate-600">#{{ $member->member_code }}</span>
                </div>
                <div class="text-center mb-6">
                    <h5 class="text-lg font-bold text-slate-800">{{ $member->name }}</h5>
                    <p class="text-sm text-slate-500">{{ $member->email }}</p>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl">
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</span>
                        @if($member->activeMembership)
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-600">AKTIF</span>
                        @else
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-600">EXPIRED</span>
                        @endif
                    </div>
                    
                    <div class="space-y-3 px-1">
                        <div class="flex items-center gap-3">
                            <i data-lucide="smartphone" class="w-4 h-4 text-slate-400"></i>
                            <span class="text-sm text-slate-600">{{ $member->phone }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i data-lucide="package" class="w-4 h-4 text-slate-400"></i>
                            <span class="text-sm font-medium text-slate-700">
                                {{ $member->activeMembership ? $member->activeMembership->package->name : 'Tanpa Paket' }}
                            </span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i data-lucide="calendar-check" class="w-4 h-4 text-slate-400"></i>
                            <span class="text-sm text-slate-600 italic">
                                Selesai: {{ $member->activeMembership ? \Carbon\Carbon::parse($member->activeMembership->end_date)->format('d M Y') : '-' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-blue-600 rounded-3xl p-6 text-white shadow-lg shadow-blue-200">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-white/20 rounded-lg">
                    <i data-lucide="dumbbell" class="w-5 h-5 text-white"></i>
                </div>
                <span class="text-[10px] font-bold uppercase tracking-widest opacity-80">Sesi Personal Trainer</span>
            </div>
            @if($member->pt)
                <h3 class="text-3xl font-bold">{{ $member->pt->remaining_sessions }} <span class="text-sm font-normal opacity-80">Sesi Sisa</span></h3>
                <div class="mt-4 h-1.5 w-full bg-white/20 rounded-full overflow-hidden">
                    <div class="h-full bg-white rounded-full" style="width: 70%"></div>
                </div>
            @else
                <p class="text-sm opacity-90 italic text-center py-2">Belum berlangganan sesi PT</p>
            @endif
        </div>
    </div>

    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col h-full">
            <div class="px-6 py-5 border-b border-slate-50 flex items-center justify-between">
                <h5 class="font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="history" class="w-5 h-5 text-gym-primary"></i>
                    Riwayat Transaksi
                </h5>
            </div>
            
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-200 border-b border-slate-100">
                            <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Tanggal</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Jenis</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Total</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Metode</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($transactions as $t)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 text-sm text-slate-600 font-medium">
                                {{ $t->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-[10px] font-bold {{ $t->type == 'member' ? 'bg-blue-50 text-blue-600' : 'bg-purple-50 text-purple-600' }}">
                                    {{ strtoupper($t->type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-slate-700">
                                Rp {{ number_format($t->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500">
                                <span class="flex items-center gap-1.5 capitalize">
                                    <i data-lucide="credit-card" class="w-3.5 h-3.5 opacity-50"></i>
                                    {{ $t->source }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-400 italic">
                                Belum ada riwayat transaksi.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection