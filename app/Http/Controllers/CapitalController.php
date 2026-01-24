<?php

namespace App\Http\Controllers;

use App\Models\Capital;
use Illuminate\Http\Request;

class CapitalController extends Controller
{
    public function index(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas'])) {
            abort(403);
        }
        $query = Capital::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('description', 'like', "%$search%")
                  ->orWhere('source', 'like', "%$search%");
        }

        // Get all capitals ordered by date ascending for running balance
        $allCapitals = Capital::orderBy('date', 'asc')->orderBy('id', 'asc')->get();
        
        // Calculate running balance
        $runningBalance = 0;
        $balanceMap = [];
        foreach ($allCapitals as $capital) {
            $runningBalance += ($capital->credit - $capital->debit);
            $balanceMap[$capital->id] = $runningBalance;
        }

        $capitals = $query->orderBy('date', 'asc')->orderBy('id', 'asc')->paginate(10);

        // Calculate stats for cards
        // Modal Masuk = Initial capital minus non-loan withdrawals (Remaining Initial Capital)
        $initialCredits = Capital::where('source', 'not like', 'Angsuran Pokok Pinjaman%')->sum('credit');
        $otherDebits = Capital::where('source', 'not like', 'Pencairan Pinjaman%')->sum('debit');
        $totalModalMasuk = $initialCredits - $otherDebits;
        
        // Modal Keluar = Outstanding Loans (Disbursements - Repayments)
        $totalLoanDisbursements = Capital::where('source', 'like', 'Pencairan Pinjaman%')->sum('debit');
        $installmentReturns = Capital::where('source', 'like', 'Angsuran Pokok Pinjaman%')->sum('credit');
        $modalKeluar = $totalLoanDisbursements - $installmentReturns;
        if ($modalKeluar < 0) $modalKeluar = 0;
        
        // Total Modal = Cash on Hand (Masuk - Keluar)
        $totalModal = $totalModalMasuk - $modalKeluar;

        return view('admin.management.capitals.index', compact(
            'capitals', 
            'balanceMap', 
            'totalModalMasuk', 
            'modalKeluar', 
            'totalModal'
        ));
    }

    public function store(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }
        $validated = $request->validate([
            'credit' => 'required|numeric|min:0',
            'debit' => 'required|numeric|min:0',
            'source' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $validated['amount'] = $validated['credit'] - $validated['debit'];

        Capital::create($validated);

        return back()->with('success', 'Data Modal berhasil ditambahkan.');
    }

    public function update(Request $request, Capital $capital)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }
        $validated = $request->validate([
            'credit' => 'required|numeric|min:0',
            'debit' => 'required|numeric|min:0',
            'source' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $validated['amount'] = $validated['credit'] - $validated['debit'];

        $capital->update($validated);

        return back()->with('success', 'Data Modal berhasil diperbarui.');
    }

    public function destroy(Capital $capital)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }
        $capital->delete();
        return back()->with('success', 'Data Modal berhasil dihapus.');
    }
}
