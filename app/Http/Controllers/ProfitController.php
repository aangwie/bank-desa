<?php

namespace App\Http\Controllers;

use App\Models\LoanInstallment;
use App\Models\OperationalExpense;
use Illuminate\Http\Request;

class ProfitController extends Controller
{
    public function index()
    {
        // Get all interest income from paid installments
        $incomes = LoanInstallment::with('loan.user')
            ->where('status', 'paid')
            ->orderBy('paid_at', 'desc')
            ->paginate(15, ['*'], 'income_page');

        // Get all expenses from profit source
        $expenses = OperationalExpense::with('expenseType')
            ->where('source', 'laba')
            ->orderBy('date', 'desc')
            ->paginate(15, ['*'], 'expense_page');

        $totalIncome = LoanInstallment::where('status', 'paid')->sum('amount_interest');
        $totalExpense = OperationalExpense::where('source', 'laba')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        return view('financial.profits.index', compact(
            'incomes',
            'expenses',
            'totalIncome',
            'totalExpense',
            'balance'
        ));
    }
}
