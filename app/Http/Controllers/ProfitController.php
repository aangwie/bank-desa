<?php

namespace App\Http\Controllers;

use App\Models\Profit;
use Illuminate\Http\Request;

class ProfitController extends Controller
{
    public function index(Request $request)
    {
        $query = Profit::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('description', 'like', "%$search%")
                  ->orWhere('source', 'like', "%$search%");
        }

        $profits = $query->orderBy('date', 'desc')->paginate(10);
        
        $totalAvailable = Profit::sum('amount');

        return view('admin.management.profits.index', compact('profits', 'totalAvailable'));
    }

    public function store(Request $request)
    {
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
        $profit->delete();
        return back()->with('success', 'Data Laba berhasil dihapus.');
    }
}
