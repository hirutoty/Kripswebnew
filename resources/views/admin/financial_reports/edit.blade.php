@extends('layouts.admin')

@section('content')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-4">
        {{ __('Edit Financial Transaction') }}
    </h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.financial-transactions.update', $financialTransaction->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="transaction_date" class="form-label">Transaction Date</label>
                    <input type="date" class="form-control" id="transaction_date" name="transaction_date" value="{{ $financialTransaction->transaction_date->format('Y-m-d') }}" required>
                </div>
                <div class="mb-3">
                    <label for="admin_id" class="form-label">Admin</label>
                    <select class="form-control" id="admin_id" name="admin_id" required>
                        @foreach($admins as $admin)
                            <option value="{{ $admin->id }}" {{ $financialTransaction->admin_id == $admin->id ? 'selected' : '' }}>{{ $admin->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="transaction_type" class="form-label">Transaction Type</label>
                    <select class="form-control" id="transaction_type" name="transaction_type" required>
                        <option value="income" {{ $financialTransaction->amount_in ? 'selected' : '' }}>Pemasukan (Uang Masuk)</option>
                        <option value="expense" {{ $financialTransaction->amount_out ? 'selected' : '' }}>Pengeluaran (Uang Keluar)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" class="form-control" id="amount" name="amount" step="0.01" value="{{ $financialTransaction->amount_in ?? $financialTransaction->amount_out }}" required>
                </div>
                <div class="mb-3">
                    <label for="type" class="form-label">Category/Status</label>
                    <input type="text" class="form-control" id="type" name="type" value="{{ $financialTransaction->type }}" placeholder="e.g., Penjualan Offline, Gaji Karyawan" required>
                </div>
                <button type="submit" class="btn btn-primary">Update Transaction</button>
            </form>
        </div>
    </div>
@endsection
