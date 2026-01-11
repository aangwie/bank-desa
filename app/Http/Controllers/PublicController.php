<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PublicController extends Controller
{
    public function loanCheck(Request $request)
    {
        $nik = $request->input('nik');
        $kode = $request->input('kode');
        $loan = null;

        if ($nik && $kode) {
            $user = User::where('nik', $nik)->where('kode', $kode)->first();
            if ($user) {
                $loan = Loan::with('installments')->where('user_id', $user->id)->where('status', 'active')->first();
                if (!$loan) {
                    return back()->with('error', 'Tidak ada pinjaman aktif untuk data tersebut.');
                }
            } else {
                return back()->with('error', 'Data NIK atau Kode tidak ditemukan.');
            }
        }

        return view('public.loan-check', compact('loan'));
    }

    public function registerForm()
    {
        return view('auth.register-member');
    }

    public function registerStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'nik' => 'required|string|size:16|unique:users',
            'alamat' => 'required|string',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'ktp' => 'required|file|mimes:jpg,jpeg,png,pdf|max:512', // 512KB = ~500KB
        ]);

        $ktpPath = null;
        if ($request->hasFile('ktp')) {
            $ktpPath = $request->file('ktp')->store('ktp_documents', 'public');
        }

        // Generate unique 5-char hex code
        do {
            $kode = strtoupper(bin2hex(random_bytes(3))); // Generates 6 chars, we'll take 5
            $kode = substr($kode, 0, 5);
        } while (User::where('kode', $kode)->exists());

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'nik' => $request->nik,
            'alamat' => $request->alamat,
            'kode' => $kode,
            'phone' => $request->phone,
            'ktp_path' => $ktpPath,
            'role' => 'nasabah',
            'is_approved' => false,
        ]);

        return redirect()->route('login')->with('success', 'Pendaftaran berhasil. Silakan tunggu persetujuan admin sebelum dapat masuk ke sistem.');
    }
}
