<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminRegistrationController extends Controller
{
    public function index()
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas'])) {
            abort(403);
        }
        $pendingUsers = User::where('role', 'nasabah')
            ->where('is_approved', false)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.registrations.index', compact('pendingUsers'));
    }

    public function approve(User $user)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }
        $user->update(['is_approved' => true]);
        return redirect()->back()->with('success', 'Nasabah berhasil disetujui.');
    }

    public function reject(User $user)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola'])) {
            abort(403);
        }
        // Delete KTP file if exists
        if ($user->ktp_path && Storage::disk('public')->exists($user->ktp_path)) {
            Storage::disk('public')->delete($user->ktp_path);
        }

        $user->delete();
        return redirect()->back()->with('success', 'Nasabah ditolak dan data dihapus.');
    }

    public function showKtp(User $user)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas'])) {
            abort(403);
        }
        if (!$user->ktp_path || !Storage::disk('public')->exists($user->ktp_path)) {
            return response()->json(['error' => 'File tidak ditemukan'], 404);
        }

        $path = Storage::disk('public')->path($user->ktp_path);
        $file = file_get_contents($path);
        $mimeType = mime_content_type($path);

        return response($file, 200)->header('Content-Type', $mimeType);
    }
}

