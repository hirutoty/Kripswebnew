<!DOCTYPE html>
<html>
<head>
    <title>Financial Report</title>
    <style>
        body {
            font-family: sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Financial Report</h2>
    <p>Date: {{ date('d M Y') }}</p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Admin</th>
                <th>Category</th>
                <th>Amount In</th>
                <th>Amount Out</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->id }}</td>
                    <td>{{ $transaction->transaction_date->format('d M Y') }}</td>
                    <td>{{ $transaction->admin->name }}</td>
                    <td>{{ $transaction->type }}</td>
                    <td>{{ $transaction->amount_in ? 'Rp ' . number_format($transaction->amount_in, 2) : '-' }}</td>
                    <td>{{ $transaction->amount_out ? 'Rp ' . number_format($transaction->amount_out, 2) : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">No transactions found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
