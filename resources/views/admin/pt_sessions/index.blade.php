@extends('layouts.admin')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h4 class="text-xl font-bold text-slate-800">Manajemen Kuota PT</h4>
        <p class="text-sm text-slate-500">Daftar member yang masih memiliki sisa sesi latihan.</p>
    </div>
    <a href="{{ route('admin.pt_sessions.create') }}" class="btn btn-primary">
        + Catat Latihan Baru
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase">Member</th>
                <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase">Paket Terakhir</th>
                <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase">Sisa Kuota</th>
                <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @forelse($memberQuotas as $mq)
            <tr class="hover:bg-slate-50/50 transition-colors">
                <td class="px-6 py-4">
                    <div class="flex flex-col">
                        <span class="text-sm font-bold text-slate-700">{{ $mq->member->name }}</span>
                        <span class="text-[10px] text-blue-500 font-medium">{{ $mq->member->member_code }}</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm text-slate-600">{{ $mq->ptPackage->name ?? 'Custom PT' }}</span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-xs font-bold">
                            {{ $mq->remaining_sessions }} Sesi
                        </span>
                    </div>
                </td>
                <td class="px-6 py-4 text-center">
                    {{-- Tombol cepat untuk ke halaman potong kuota --}}
                    <a href="{{ route('admin.pt_sessions.create', ['member_pt_id' => $mq->id]) }}" 
                       class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold hover:bg-blue-100 transition-colors">
                        Potong Kuota
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-10 text-center text-slate-400 italic">
                    Belum ada member yang mengambil paket PT atau kuota sudah habis.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection