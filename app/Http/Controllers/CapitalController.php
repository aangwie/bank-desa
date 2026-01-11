<?php

namespace App\Http\Controllers;

use App\Models\Capital;
use App\Models\Loan;
use App\Models\LoanInstallment;
use Illuminate\Http\Request;

class CapitalController extends Controller
{
    public function index()
    {
        $capitals = Capital::orderBy('created_at', 'desc')->paginate(15);
        
        // Calculate financial statistics
        $totalInjections = Capital::where('type', 'in')->sum('amount');
        $totalDeductions = Capital::where('type', 'out')->sum('amount');
        $initialCapitalPool = $totalInjections - $totalDeductions;
        
        $totalDisbursed = Loan::whereIn('status', ['active', 'paid', 'approved'])->sum('amount'); 
        $totalRepaidPrincipal = LoanInstallment::where('status', 'paid')->sum('amount_principal');
        $totalOperationalFromModal = \App\Models\OperationalExpense::where('source', 'modal')->sum('amount');
        
        $currentPool = $initialCapitalPool 
            - Loan::whereIn('status', ['active', 'paid'])->sum('amount') 
            + $totalRepaidPrincipal
            - $totalOperationalFromModal;

        return view('financial.capitals.index', compact(
            'capitals', 
            'initialCapitalPool', 
            'totalDisbursed', 
            'totalRepaidPrincipal', 
            'currentPool'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'type' => 'required|in:in,out',
            'description' => 'required|string|max:255',
        ]);

        Capital::create($validated);

        return back()->with('success', 'Data modal berhasil dicatat.');
    }

    public function destroy(Capital $capital)
    {
        $capital->delete();
        return back()->with('success', 'Data modal berhasil dihapus.');
    }
}
