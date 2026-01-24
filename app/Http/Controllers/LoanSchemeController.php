<?php

namespace App\Http\Controllers;

use App\Models\LoanScheme;
use Illuminate\Http\Request;

class LoanSchemeController extends Controller
{
    public function index()
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas'])) {
            abort(403);
        }
        $schemes = LoanScheme::orderBy('duration', 'asc')->get();
        return response()->json($schemes);
    }

    public function store(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }
        $validated = $request->validate([
            'duration' => 'required|integer|min:1|unique:loan_schemes,duration',
            'interest_rate' => 'required|numeric|min:0',
            'savings_rate' => 'required|numeric|min:0',
        ]);

        LoanScheme::create($validated);

        return back()->with('success', 'Skema pinjaman berhasil ditambahkan.');
    }

    public function update(Request $request, LoanScheme $loanScheme)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }
        $validated = $request->validate([
            'duration' => 'required|integer|min:1|unique:loan_schemes,duration,' . $loanScheme->id,
            'interest_rate' => 'required|numeric|min:0',
            'savings_rate' => 'required|numeric|min:0',
        ]);

        $loanScheme->update($validated);

        return back()->with('success', 'Skema pinjaman berhasil diperbarui.');
    }

    public function destroy(LoanScheme $loanScheme)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }
        $loanScheme->delete();
        return back()->with('success', 'Skema pinjaman berhasil dihapus.');
    }
}
