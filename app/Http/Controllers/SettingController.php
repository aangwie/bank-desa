<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas'])) {
            abort(403);
        }

        $settings = Setting::all()->pluck('value', 'key');
        $loanSchemes = \App\Models\LoanScheme::orderBy('duration', 'asc')->get();
        return view('settings.index', compact('settings', 'loanSchemes'));
    }

    public function update(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }

        $validated = $request->validate([
            'interest_rate' => 'required|numeric|min:0',
            'savings_rate' => 'required|numeric|min:0',
            'loan_duration' => 'required|integer|min:1',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }
}
