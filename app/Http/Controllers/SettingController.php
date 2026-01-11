<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'pengelola') {
            abort(403);
        }

        $settings = Setting::all()->pluck('value', 'key');
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'pengelola') {
            abort(403);
        }

        $validated = $request->validate([
            'interest_rate' => 'required|numeric|min:0',
            'savings_rate' => 'required|numeric|min:0',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }
}
