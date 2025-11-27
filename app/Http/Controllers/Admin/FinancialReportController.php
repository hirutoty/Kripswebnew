<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialTransaction;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class FinancialReportController extends Controller
{
    public function index(Request $request)
    {
        $query = FinancialTransaction::query();

        if ($request->has('search') && $request->search != '') {
            $query->whereHas('admin', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            })->orWhere('type', 'like', '%' . $request->search . '%');
        }

        $transactions = $query->latest()->paginate(15);
        $totalBalance = FinancialTransaction::sum('amount_in') - FinancialTransaction::sum('amount_out');

        return view('admin.financial_report', compact('transactions', 'totalBalance'));
    }

    public function create()
    {
        $admins = User::role('ADMIN')->get();
        $today = Carbon::now()->format('Y-m-d');
        return view('admin.financial_reports.create', compact('today', 'admins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'admin_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'transaction_type' => 'required|string|in:income,expense',
            'type' => 'required|string',
            'transaction_date' => 'required|date',
        ]);

        $data = $request->only(['admin_id', 'type', 'transaction_date']);

        if ($request->transaction_type === 'income') {
            $data['amount_in'] = $request->amount;
            $data['amount_out'] = null;
        } else {
            $data['amount_in'] = null;
            $data['amount_out'] = $request->amount;
        }

        FinancialTransaction::create($data);

        return redirect()->route('admin.financial-transactions.index')
                         ->with('success', 'Transaction created successfully.');
    }

    public function edit(FinancialTransaction $financialTransaction)
    {
        $admins = User::role('ADMIN')->get();
        return view('admin.financial_reports.edit', compact('financialTransaction', 'admins'));
    }

    public function update(Request $request, FinancialTransaction $financialTransaction)
    {
        $request->validate([
            'admin_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'transaction_type' => 'required|string|in:income,expense',
            'type' => 'required|string',
            'transaction_date' => 'required|date',
        ]);

        $data = $request->only(['admin_id', 'type', 'transaction_date']);

        if ($request->transaction_type === 'income') {
            $data['amount_in'] = $request->amount;
            $data['amount_out'] = null;
        } else {
            $data['amount_in'] = null;
            $data['amount_out'] = $request->amount;
        }

        $financialTransaction->update($data);

        return redirect()->route('admin.financial-transactions.index')
                         ->with('success', 'Transaction updated successfully.');
    }

    public function destroy(FinancialTransaction $financialTransaction)
    {
        $financialTransaction->delete();

        return redirect()->route('admin.financial-transactions.index')
                         ->with('success', 'Transaction deleted successfully.');
    }

    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:financial_transactions,id',
        ]);

        FinancialTransaction::whereIn('id', $request->ids)->delete();

        return redirect()->route('admin.financial-transactions.index')
                         ->with('success', 'Selected transactions deleted successfully.');
    }

    public function generatePDF(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:financial_transactions,id',
        ]);

        $transactions = FinancialTransaction::whereIn('id', $request->ids)->get();

        $pdf = Pdf::loadView('admin.financial_reports.pdf', compact('transactions'));

        return $pdf->download('financial-report.pdf');
    }
}
