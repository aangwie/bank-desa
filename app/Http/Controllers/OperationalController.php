<?php

namespace App\Http\Controllers;

use App\Models\Operational;
use Illuminate\Http\Request;

class OperationalController extends Controller
{
    public function index(Request $request)
    {
        $query = Operational::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('description', 'like', "%$search%");
        }

        $operationals = $query->orderBy('date', 'desc')->paginate(10);

        return view('admin.management.operationals.index', compact('operationals'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:pemasukan,pengeluaran',
            'source_type' => 'required|in:capital,profit',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        Operational::create($validated);

        return back()->with('success', 'Data Operasional berhasil ditambahkan.');
    }

    public function update(Request $request, Operational $operational)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:pemasukan,pengeluaran',
            'source_type' => 'required|in:capital,profit',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $operational->update($validated);

        return back()->with('success', 'Data Operasional berhasil diperbarui.');
    }

    public function destroy(Operational $operational)
    {
        $operational->delete();
        return back()->with('success', 'Data Operasional berhasil dihapus.');
    }
}
