@extends('layouts.admin')

@section('content')
<h4>Transaksi Online</h4>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table">
<tr>
    <th>Kode</th>
    <th>Member</th>
    <th>Total</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

@foreach($transactions as $t)
<tr>
    <td>{{ $t->transaction_code }}</td>
    <td>{{ optional($t->member)->name }}</td>
    <td>Rp {{ number_format($t->total_amount) }}</td>
    <td>{{ $t->status }}</td>
    <td>
        @if($t->status == 'pending')
        <form method="POST" action="{{ route('admin.transactions.online.approve', $t->id) }}">
            @csrf
            <button class="btn btn-success btn-sm">Approve</button>
        </form>
        @endif
    </td>
</tr>
@endforeach
</table>
@endsection
