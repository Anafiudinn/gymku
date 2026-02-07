@extends('layouts.admin')

@section('content')
<div class="flex justify-between mb-4">
    <h3 class="text-lg font-bold">Paket Membership</h3>
    <a href="{{ route('admin.membership-packages.create') }}"
       class="btn btn-primary">+ Tambah Paket</a>
</div>

<table class="table-auto w-full">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Durasi</th>
            <th>Harga</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($packages as $p)
        <tr>
            <td>{{ $p->name }}</td>
            <td>{{ $p->duration_days }} hari</td>
            <td>Rp {{ number_format($p->price) }}</td>
            <td>{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td>
                <a href="{{ route('admin.membership-packages.edit',$p) }}">Edit</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
