@extends('layouts.admin')

@section('content')
{{-- Library Select2 & Custom CSS --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Styling agar Select2 menyatu dengan Tailwind */
    .select2-container--default .select2-selection--single {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        height: 50px;
        padding: 10px;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 50px; }
    .select2-dropdown { border: 1px solid #e2e8f0; border-radius: 1rem; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
</style>

<div class="max-w-12xl mx-auto">
    <div class="mb-6">
        <h4 class="text-2xl font-bold text-slate-800">Kasir Onsite</h4>
        <p class="text-sm text-slate-500">Registrasi member baru atau perpanjangan paket dengan cepat.</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-600 rounded-2xl animate-in fade-in duration-300">
            <div class="flex items-center gap-2 mb-2 font-bold uppercase text-[10px] tracking-widest">
                <i data-lucide="alert-circle" class="w-4 h-4"></i> Input Tidak Valid
            </div>
            <ul class="text-sm space-y-1 ml-6 list-disc">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="mb-6 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-2xl shadow-sm animate-in slide-in-from-top-4 duration-300">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.transactions.member.store') }}" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            {{-- SEKSI MEMBER --}}
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
                <div class="flex items-center gap-2 mb-2 text-blue-600">
                    <i data-lucide="users" class="w-5 h-5"></i>
                    <h5 class="font-bold uppercase text-[11px] tracking-widest text-slate-400">Informasi Member</h5>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700">Jenis Member</label>
                    <select name="member_type" id="memberType" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-sm font-medium" required>
                        <option value="baru">Member Baru (Pendaftaran)</option>
                        <option value="lama">Member Lama (Perpanjangan)</option>
                    </select>
                </div>

                <div id="memberLamaDiv" class="space-y-2" style="display:none">
                    <label class="text-sm font-semibold text-slate-700">Cari Data Member</label>
                    <select name="member_id" class="select2-member w-full">
                        <option value="">-- Ketik Nama/WA/Kode --</option>
                        @foreach($members as $m)
                            <option value="{{ $m->id }}">
                                {{ $m->member_code ?? 'No-Code' }} - {{ $m->name }} ({{ $m->phone }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="memberBaruDiv" class="space-y-4 animate-in fade-in slide-in-from-bottom-2 duration-300">
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                        <input type="text" name="name" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:border-blue-500 outline-none text-sm transition-all" placeholder="Masukkan nama member...">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">No WhatsApp</label>
                        <input type="text" name="phone" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:border-blue-500 outline-none text-sm transition-all" placeholder="0812xxxx">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Email</label>
                        <input type="email" name="email" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:border-blue-500 outline-none text-sm transition-all" placeholder="email@contoh.com">
                    </div>
                </div>
            </div>

            {{-- SEKSI TRANSAKSI --}}
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-2 text-blue-600">
                        <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                        <h5 class="font-bold uppercase text-[11px] tracking-widest text-slate-400">Detail Layanan</h5>
                    </div>

                    <div class="space-y-2 mb-4">
                        <label class="text-sm font-semibold text-slate-700">Jenis Layanan</label>
                        <select name="type" id="transactionType" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-sm font-medium" required>
                            <option value="membership">Membership (Gym Access)</option>
                            <option value="pt" id="optionPT">Personal Trainer (PT)</option>
                        </select>
                        <p id="ptWarning" class="text-[10px] text-rose-500 font-bold italic animate-pulse" style="display:none;">* Member baru wajib daftar Membership terlebih dahulu.</p>
                    </div>

                    <div id="membershipPackageDiv" class="space-y-2 animate-in fade-in duration-300">
                        <label class="text-sm font-semibold text-slate-700">Pilih Paket Membership</label>
                        <select name="membership_package_id" class="w-full px-4 py-3 bg-blue-50 border border-blue-100 text-blue-800 rounded-2xl font-bold text-sm outline-none">
                            <option value="">-- Pilih Paket Membership --</option>
                            @foreach($membershipPackages as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="ptPackageDiv" class="space-y-2 animate-in fade-in duration-300" style="display:none">
                        <label class="text-sm font-semibold text-slate-700">Pilih Paket PT</label>
                        <select name="pt_package_id" class="w-full px-4 py-3 bg-purple-50 border border-purple-100 text-purple-800 rounded-2xl font-bold text-sm outline-none">
                            <option value="">-- Pilih Paket PT --</option>
                            @foreach($ptPackages as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-4 space-y-2">
                        <label class="text-sm font-semibold text-slate-700">Metode Pembayaran</label>
                        <div class="grid grid-cols-3 gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" name="payment_method" value="cash" class="peer hidden" checked>
                                <div class="p-3 text-center border border-slate-200 rounded-2xl text-xs font-bold peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 transition-all">CASH</div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="payment_method" value="debit" class="peer hidden">
                                <div class="p-3 text-center border border-slate-200 rounded-2xl text-xs font-bold peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 transition-all">DEBIT</div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="payment_method" value="transfer" class="peer hidden">
                                <div class="p-3 text-center border border-slate-200 rounded-2xl text-xs font-bold peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 transition-all">TRANSFER</div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full py-4 bg-blue-600 text-white rounded-2xl font-bold shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-all flex items-center justify-center gap-2 uppercase tracking-widest text-sm">
                        <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                        Simpan Transaksi
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- SCRIPT TETAP SAMA NAMUN DISESUAIKAN CLASS-NYA --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('.select2-member').select2({
            placeholder: "-- Cari Nama, WA, atau Kode --",
            allowClear: true
        });

        const memberType = $('#memberType');
        const memberLamaDiv = $('#memberLamaDiv');
        const memberBaruDiv = $('#memberBaruDiv');
        const transactionType = $('#transactionType');
        const optionPT = $('#optionPT');
        const ptWarning = $('#ptWarning');
        const membershipDiv = $('#membershipPackageDiv');
        const ptDiv = $('#ptPackageDiv');

        memberType.on('change', function () {
            const isLama = $(this).val() === 'lama';
            if (isLama) {
                memberLamaDiv.show();
                memberBaruDiv.hide();
                optionPT.prop('disabled', false); 
                ptWarning.hide();
            } else {
                memberLamaDiv.hide();
                memberBaruDiv.show();
                transactionType.val('membership').change();
                optionPT.prop('disabled', true);
                ptWarning.show();
            }
        });

        transactionType.on('change', function () {
            const isMembership = $(this).val() === 'membership';
            if (isMembership) {
                membershipDiv.show();
                ptDiv.hide();
            } else {
                membershipDiv.hide();
                ptDiv.show();
            }
        });

        memberType.trigger('change');
        transactionType.trigger('change');
    });
</script>
@endsection