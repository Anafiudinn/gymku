@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Paket: {{ $membershipPackage->name }}</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.membership-packages.update', $membershipPackage->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Paket</label>
                {{-- value diisi dari database, old() fungsinya biar kalau error ketikan kita gak ilang --}}
                <input type="text" name="name" class="form-control" 
                       value="{{ old('name', $membershipPackage->name) }}">
            </div>

            <div class="mb-3">
                <label>Durasi (Hari)</label>
                <input type="number" name="duration_days" class="form-control" 
                       value="{{ old('duration_days', $membershipPackage->duration_days) }}">
            </div>

            <div class="mb-3">
                <label>Harga (Rp)</label>
                <input type="number" name="price" class="form-control" 
                       value="{{ old('price', $membershipPackage->price) }}">
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="is_active" class="form-control">
                    {{-- Kita pakai ternary operator untuk nge-check mana yang aktif --}}
                    <option value="1" {{ $membershipPackage->is_active ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ !$membershipPackage->is_active ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.membership-packages.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection