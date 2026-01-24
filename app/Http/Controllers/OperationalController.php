<?php

namespace App\Http\Controllers;

use App\Models\Operational;
use App\Models\Capital;
use App\Models\Profit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperationalController extends Controller
{
    public function index(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas'])) {
            abort(403);
        }
        $query = Operational::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('description', 'like', "%$search%");
        }

        $operationals = $query->orderBy('date', 'desc')->paginate(10);
        
        // Calculate available balances
        $capitalBalance = Capital::sum('amount');
        
        // Calculate total taken from each source (pengeluaran)
        $capitalTaken = Operational::where('type', 'pengeluaran')
            ->where('source_type', 'capital')
            ->sum('amount');
            
        $profitTaken = Operational::where('type', 'pengeluaran')
            ->where('source_type', 'profit')
            ->sum('amount');
        
        // Calculate Net Profit (same formula everywhere)
        // Net Profit = Gross Profit - Profit Operational - Bonus Refunds
        $grossProfit = Profit::where('amount', '>', 0)->sum('amount');
        $totalBonuses = \App\Models\Saving::where('description', 'like', 'Bonus pelunasan%')->sum('amount');
        $profitBalance = $grossProfit - $profitTaken - $totalBonuses;

        return view('admin.management.operationals.index', compact(
            'operationals', 
            'capitalBalance', 
            'profitBalance',
            'capitalTaken',
            'profitTaken'
        ));
    }

    public function store(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:pemasukan,pengeluaran',
            'source_type' => 'required|in:capital,profit',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            // Check balance if expenditure
            if ($validated['type'] === 'pengeluaran') {
                if ($validated['source_type'] === 'capital') {
                    $balance = Capital::sum('amount');
                } else {
                    // Net Profit = Gross Profit - Profit Operational - Bonus Refunds
                    $grossProfit = Profit::where('amount', '>', 0)->sum('amount');
                    $profitTaken = Operational::where('type', 'pengeluaran')
                        ->where('source_type', 'profit')
                        ->sum('amount');
                    $totalBonuses = \App\Models\Saving::where('description', 'like', 'Bonus pelunasan%')->sum('amount');
                    $balance = $grossProfit - $profitTaken - $totalBonuses;
                }
                
                if ($validated['amount'] > $balance) {
                    return back()->with('error', 'Saldo ' . ($validated['source_type'] === 'capital' ? 'Modal' : 'Laba Bersih') . ' tidak mencukupi.');
                }
            }

            $operational = Operational::create($validated);

            // Sync with Capital/Profit if expenditure
            if ($validated['type'] === 'pengeluaran') {
                $data = [
                    'operational_id' => $operational->id,
                    'amount' => -$validated['amount'], // Negative amount
                    'source' => 'Biaya Operasional',
                    'date' => $validated['date'],
                    'description' => 'Biaya Operasional: ' . ($validated['description'] ?? '-'),
                ];

                if ($validated['source_type'] === 'capital') {
                    $data['credit'] = 0;
                    $data['debit'] = $validated['amount'];
                    Capital::create($data);
                } else {
                    Profit::create($data);
                }
            }

            return back()->with('success', 'Data Operasional berhasil ditambahkan.');
        });
    }

    public function update(Request $request, Operational $operational)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:pemasukan,pengeluaran',
            'source_type' => 'required|in:capital,profit',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request, $operational, $validated) {
            // Revert previous deduction logic first (simplest way is to remove old link and re-check)
            // But we need to check balance closely.
            
            // 1. Delete linked Capital/Profit record
            Capital::where('operational_id', $operational->id)->delete();
            Profit::where('operational_id', $operational->id)->delete();
            
            // 2. Check new balance
            if ($validated['type'] === 'pengeluaran') {
                if ($validated['source_type'] === 'capital') {
                    $balance = Capital::sum('amount');
                } else {
                    // Use net profit (same formula as dashboard and index)
                    $grossProfit = Profit::sum('amount');
                    $totalBonuses = \App\Models\Saving::where('description', 'like', 'Bonus pelunasan%')->sum('amount');
                    $balance = $grossProfit - $totalBonuses;
                }
                
                if ($validated['amount'] > $balance) {
                    // Rollback relies on exception
                    throw new \Exception('Saldo ' . ($validated['source_type'] === 'capital' ? 'Modal' : 'Laba Bersih') . ' tidak mencukupi.');
                }
            }

            $operational->update($validated);

            // 3. Create new linked Record
            if ($validated['type'] === 'pengeluaran') {
                $data = [
                    'operational_id' => $operational->id,
                    'amount' => -$validated['amount'],
                    'source' => 'Biaya Operasional',
                    'date' => $validated['date'],
                    'description' => 'Biaya Operasional: ' . ($validated['description'] ?? '-'),
                ];

                if ($validated['source_type'] === 'capital') {
                    $data['credit'] = 0;
                    $data['debit'] = $validated['amount'];
                    Capital::create($data);
                } else {
                    Profit::create($data);
                }
            }
            
            return back()->with('success', 'Data Operasional berhasil diperbarui.');

        });
    }

    public function destroy(Operational $operational)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }
        DB::transaction(function () use ($operational) {
            // Delete linked records first
            Capital::where('operational_id', $operational->id)->delete();
            Profit::where('operational_id', $operational->id)->delete();
            
            $operational->delete();
        });
        
        return back()->with('success', 'Data Operasional berhasil dihapus.');
    }
}
