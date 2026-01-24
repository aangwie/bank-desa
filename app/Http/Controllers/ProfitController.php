<?php

namespace App\Http\Controllers;

use App\Models\Profit;
use Illuminate\Http\Request;

class ProfitController extends Controller
{
    public function index(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas'])) {
            abort(403);
        }
        $query = Profit::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('description', 'like', "%$search%")
                  ->orWhere('source', 'like', "%$search%");
        }

        $profits = $query->orderBy('date', 'desc')->get();
        
        // Following user formula: 
        // 1. Total Laba Kotor = Sum of all positive profit entries
        // 2. Pengembalian Laba ke Nasabah = Sum of all interest bonuses given to nasabah
        // 3. Laba Diambil Operasional = Sum of operational expenses from profit
        // 4. Total Laba Bersih = Laba Kotor - Pengembalian - Laba Operasional
        $totalLabaKotor = Profit::where('amount', '>', 0)->sum('amount');
        $totalPengembalian = \App\Models\Saving::where('description', 'like', 'Bonus pelunasan%')->sum('amount');
        $labaOperasional = \App\Models\Operational::where('type', 'pengeluaran')
            ->where('source_type', 'profit')
            ->sum('amount');
        $totalLabaBersih = $totalLabaKotor - $totalPengembalian - $labaOperasional;

        return view('admin.management.profits.index', compact(
            'profits', 
            'totalLabaKotor', 
            'totalPengembalian', 
            'labaOperasional',
            'totalLabaBersih'
        ));
    }

    public function store(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'source' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        Profit::create($validated);

        return back()->with('success', 'Data Laba berhasil ditambahkan.');
    }

    public function update(Request $request, Profit $profit)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'source' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $profit->update($validated);

        return back()->with('success', 'Data Laba berhasil diperbarui.');
    }

    public function destroy(Profit $profit)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }
        $profit->delete();
        return back()->with('success', 'Data Laba berhasil dihapus.');
    }
}
