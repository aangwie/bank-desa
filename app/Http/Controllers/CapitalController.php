<?php

namespace App\Http\Controllers;

use App\Models\Capital;
use Illuminate\Http\Request;

class CapitalController extends Controller
{
    public function index(Request $request)
    {
        $query = Capital::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('description', 'like', "%$search%")
                  ->orWhere('source', 'like', "%$search%");
        }

        $capitals = $query->orderBy('date', 'desc')->paginate(10);

        return view('admin.management.capitals.index', compact('capitals'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'source' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        Capital::create($validated);

        return back()->with('success', 'Data Modal berhasil ditambahkan.');
    }

    public function update(Request $request, Capital $capital)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'source' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $capital->update($validated);

        return back()->with('success', 'Data Modal berhasil diperbarui.');
    }

    public function destroy(Capital $capital)
    {
        $capital->delete();
        return back()->with('success', 'Data Modal berhasil dihapus.');
    }
}
