<?php

namespace App\Http\Controllers;

use App\Models\ExpenseType;
use App\Models\OperationalExpense;
use Illuminate\Http\Request;

class OperationalExpenseController extends Controller
{
    public function index()
    {
        $expenses = OperationalExpense::with('expenseType')
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $expenseTypes = ExpenseType::orderBy('name')->get();
        
        // Modal balance calculation
        $totalInjections = \App\Models\Capital::where('type', 'in')->sum('amount');
        $totalDeductions = \App\Models\Capital::where('type', 'out')->sum('amount');
        $initialCapitalPool = $totalInjections - $totalDeductions;
        $totalLoansDisbursed = \App\Models\Loan::whereIn('status', ['active', 'paid'])->sum('amount');
        $totalPrincipalRepaid = \App\Models\LoanInstallment::where('status', 'paid')->sum('amount_principal');
        $totalOperationalFromModal = OperationalExpense::where('source', 'modal')->sum('amount');
        
        $currentModalBalance = $initialCapitalPool - $totalLoansDisbursed + $totalPrincipalRepaid - $totalOperationalFromModal;

        // Profit balance calculation
        $totalInterestIncome = \App\Models\LoanInstallment::where('status', 'paid')->sum('amount_interest');
        $totalOperationalFromProfit = OperationalExpense::where('source', 'laba')->sum('amount');
        $currentProfitBalance = $totalInterestIncome - $totalOperationalFromProfit;

        return view('financial.expenses.index', compact(
            'expenses', 
            'expenseTypes', 
            'totalOperationalFromProfit', 
            'totalOperationalFromModal',
            'currentModalBalance',
            'currentProfitBalance'
        ));
    }

    public function storeType(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            return back()->with('error', 'Hanya Admin yang dapat menambah jenis pengeluaran.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:expense_types,name',
        ]);

        ExpenseType::create($validated);

        return back()->with('success', 'Jenis pengeluaran berhasil ditambahkan.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_type_id' => 'required|exists:expense_types,id',
            'amount' => 'required|numeric|min:0',
            'source' => 'required|in:laba,modal',
            'date' => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        OperationalExpense::create($validated);

        return back()->with('success', 'Catatan pengeluaran berhasil disimpan.');
    }

    public function destroy(OperationalExpense $expense)
    {
        if (auth()->user()->role !== 'admin') {
            return back()->with('error', 'Hanya Admin yang dapat menghapus data pengeluaran.');
        }

        $expense->delete();

        return back()->with('success', 'Data pengeluaran berhasil dihapus.');
    }

    public function destroyType(ExpenseType $type)
    {
        if (auth()->user()->role !== 'admin') {
            return back()->with('error', 'Hanya Admin yang dapat menghapus jenis pengeluaran.');
        }

        if ($type->expenses()->count() > 0) {
            return back()->with('error', 'Gagal menghapus! Jenis pengeluaran ini masih digunakan pada data transaksi.');
        }

        $type->delete();

        return back()->with('success', 'Jenis pengeluaran berhasil dihapus.');
    }
}
