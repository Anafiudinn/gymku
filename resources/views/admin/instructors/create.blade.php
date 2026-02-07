@extends('layouts.admin')

@section('content')
    <div class="max-w-12xl mx-auto">
        <div class="mb-3 flex items-center gap-2">
            <a href="{{ route('admin.instructors.index') }}"
                class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-gym-primary transition-all shadow-sm">
                <i data-lucide="chevron-left" class="w-5 h-5"></i>
            </a>
            <div>
                <h4 class="text-xl font-bold text-slate-800">Tambah Instruktur Baru</h4>
                <p class="text-sm text-slate-500">Daftarkan pelatih baru ke dalam sistem GymPro.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-2xl">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-8">
                <form method="POST" action="{{ route('admin.instructors.store') }}" class="space-y-6">
                    @csrf

                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Nama
                            Lengkap</label>
                        <div class="relative group">
                            <div
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-gym-primary transition-colors">
                                <i data-lucide="user-plus" class="w-5 h-5"></i>
                            </div>
                            <input type="text" name="name"
                                class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border {{ $errors->has('name') ? 'border-rose-300 ring-4 ring-rose-500/5' : 'border-slate-200' }} rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-gym-primary outline-none transition-all text-sm font-medium"
                                placeholder="Contoh: John Doe" value="{{ old('name') }}">
                        </div>
                        @error('name')
                            <p class="text-xs text-rose-500 font-medium ml-1 flex items-center gap-1">
                                <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">No. WhatsApp /
                            Telepon</label>
                        <div class="relative group">
                            <div
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-gym-primary transition-colors">
                                <i data-lucide="smartphone" class="w-5 h-5"></i>
                            </div>
                            <input type="text" name="phone"
                                class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border {{ $errors->has('phone') ? 'border-rose-300 ring-4 ring-rose-500/5' : 'border-slate-200' }} rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-gym-primary outline-none transition-all text-sm font-medium"
                                placeholder="0812xxxx" value="{{ old('phone') }}">
                        </div>
                        @error('phone')
                            <p class="text-xs text-rose-500 font-medium ml-1 flex items-center gap-1">
                                <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="pt-4 flex flex-col sm:flex-row gap-3">
                        <button type="submit"
                            class="flex-1 py-4 bg-gym-primary text-white rounded-2xl font-bold shadow-lg shadow-blue-500/30 hover:bg-blue-600 hover:shadow-blue-500/40 transition-all flex items-center justify-center gap-2">
                            <i data-lucide="send" class="w-5 h-5"></i>
                            Simpan Instruktur
                        </button>
                        <a href="{{ route('admin.instructors.index') }}"
                            class="sm:w-1/3 py-4 bg-slate-100 text-slate-600 rounded-2xl font-bold hover:bg-slate-200 transition-all flex items-center justify-center gap-2">
                            Batal
                        </a>
                    </div>
                </form>
            </div>

            <div class="px-8 py-4 bg-slate-50 border-t border-slate-100 flex items-center gap-3">
                <div class="p-1.5 bg-amber-100 text-amber-600 rounded-lg">
                    <i data-lucide="lightbulb" class="w-4 h-4"></i>
                </div>
                <p class="text-[11px] text-slate-500 font-medium">Pastikan nomor WhatsApp aktif untuk memudahkan koordinasi
                    dengan member.</p>
            </div>
        </div>
    </div>
@endsection