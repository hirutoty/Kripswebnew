@extends('layouts.admin')

@push('styles')
<style>
    .print-only {
        display: none;
    }
    @media print {
        body * {
            visibility: hidden;
        }
        .print-area, .print-area * {
            visibility: visible;
        }
        .print-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .no-print {
            display: none !important;
        }
        .print-only {
            display: block;
        }
    }
</style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Keuangan') }}
        </h2>
        <div>
            <a href="{{ route('admin.financial-transactions.create') }}" class="btn btn-primary">Tambah Transaksi</a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Total Saldo Akhir</div>
        <div class="card-body">
            <h3 class="text-center">Rp {{ number_format($totalBalance, 2) }}</h3>
        </div>
    </div>

    <div class="card no-print">
        <div class="card-body">
            <form action="{{ route('admin.financial-transactions.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama admin atau kategori..." value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">Cari</button>
                </div>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success mt-4 no-print">
            {{ session('success') }}
        </div>
    @endif

    <form id="bulk-form" action="{{ route('admin.financial-transactions.bulk-delete') }}" method="POST">
        @csrf
        @method('DELETE')
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center no-print">
                Laporan Keuangan
                <div>
                    <button type="button" id="print-selected" class="btn btn-secondary btn-sm">Cetak Pilihan</button>
                    <button type="submit" id="delete-selected" class="btn btn-danger btn-sm">Hapus Pilihan</button>
                </div>
            </div>
            <div class="card-body print-area">
                <div class="print-only mb-3">
                    <h4>Laporan Keuangan (Data Pilihan)</h4>
                    <p>Tanggal Cetak: {{ date('d M Y') }}</p>
                </div>
                <table class="table table-bordered">
                    <thead class="bg-light">
                        <tr>
                            <th class="no-print"><input type="checkbox" id="select-all"></th>
                            <th scope="col">ID</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Admin Input</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Uang Masuk</th>
                            <th scope="col">Uang Keluar</th>
                            <th scope="col" class="no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr data-id="{{ $transaction->id }}">
                                <td class="no-print"><input type="checkbox" name="ids[]" value="{{ $transaction->id }}" class="row-checkbox"></td>
                                <td>{{ $transaction->id }}</td>
                                <td>{{ $transaction->transaction_date->format('d M Y') }}</td>
                                <td>{{ $transaction->admin->name }}</td>
                                <td>{{ $transaction->type }}</td>
                                <td>{{ $transaction->amount_in ? 'Rp ' . number_format($transaction->amount_in, 2) : '-' }}</td>
                                <td>{{ $transaction->amount_out ? 'Rp ' . number_format($transaction->amount_out, 2) : '-' }}</td>
                                <td class="no-print">
                                    <a href="{{ route('admin.financial-transactions.edit', $transaction->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.financial-transactions.destroy', $transaction->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="no-print">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Select All Checkbox
        const selectAll = document.getElementById('select-all');
        const checkboxes = document.querySelectorAll('.row-checkbox');

        selectAll.addEventListener('change', function () {
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        // Single checkbox event to uncheck "Select All"
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                if (!this.checked) {
                    selectAll.checked = false;
                }
            });
        });

        // Confirm bulk delete
        const bulkForm = document.getElementById('bulk-form');
        bulkForm.addEventListener('submit', function (e) {
            const checked = document.querySelectorAll('.row-checkbox:checked');
            if (checked.length === 0) {
                alert('Pilih setidaknya satu data untuk dihapus.');
                e.preventDefault();
                return;
            }
            if (!confirm('Yakin ingin menghapus ' + checked.length + ' data yang dipilih?')) {
                e.preventDefault();
            }
        });

        // Print selected
        const printSelectedBtn = document.getElementById('print-selected');
        printSelectedBtn.addEventListener('click', function() {
            const checked = document.querySelectorAll('.row-checkbox:checked');
            if (checked.length === 0) {
                alert('Pilih setidaknya satu data untuk dicetak.');
                return;
            }

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('admin.financial-transactions.pdf') }}";
            form.target = '_blank';

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = "{{ csrf_token() }}";
            form.appendChild(csrfInput);

            checked.forEach(checkbox => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = checkbox.value;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        });
    });
</script>
@endpush
