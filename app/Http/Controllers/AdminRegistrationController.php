<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminRegistrationController extends Controller
{
    public function index()
    {
        $pendingUsers = User::where('role', 'nasabah')
            ->where('is_approved', false)
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.registrations.index', compact('pendingUsers'));
    }

    public function approve(User $user)
    {
        $user->update(['is_approved' => true]);
        return redirect()->back()->with('success', 'Nasabah berhasil disetujui.');
    }

    public function reject(User $user)
    {
        // Delete KTP file if exists
        if ($user->ktp_path && Storage::disk('public')->exists($user->ktp_path)) {
            Storage::disk('public')->delete($user->ktp_path);
        }

        $user->delete();
        return redirect()->back()->with('success', 'Nasabah ditolak dan data dihapus.');
    }
}
