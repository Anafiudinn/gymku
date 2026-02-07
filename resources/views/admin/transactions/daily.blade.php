@extends('layouts.admin')

@section('content')
<h4>Transaksi Tamu Harian</h4>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('admin.transactions.daily.store') }}">
@csrf

<div class="card">
    <div class="card-body">
        <label>Nama Tamu</label>
        <input type="text" name="guest_name" class="form-control">

        <label class="mt-2">Total Bayar</label>
        <input type="number" name="total_amount" class="form-control">

        <label class="mt-2">Metode Bayar</label>
        <select name="payment_method" class="form-control">
            <option value="cash">Cash</option>
            <option value="debit">Debit</option>
            <option value="transfer">Transfer</option>
        </select>

        <button class="btn btn-success mt-3">Simpan</button>
    </div>
</div>
</form>
@endsection
