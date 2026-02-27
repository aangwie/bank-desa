<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        return view('admin.system.backup');
    }

    public function store()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $filename = 'backup-' . date('Y-m-d-H-i-s') . '.sql';

        // Settings/Configs
        $host = config('database.connections.mysql.host');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $database = config('database.connections.mysql.database');

        // Determine dump command path (try common windows paths if not in PATH)
        $dumpCommandPath = 'mysqldump';
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            if (file_exists('C:/xampp/mysql/bin/mysqldump.exe')) {
                $dumpCommandPath = 'C:/xampp/mysql/bin/mysqldump.exe';
            }
        }

        // Create temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'sql');

        // Build command
        // Note: Using --column-statistics=0 is often needed for compatibility
        $command = sprintf(
            '"%s" --user="%s" --password="%s" --host="%s" "%s" > "%s"',
            $dumpCommandPath,
            $username,
            $password,
            $host,
            $database,
            $tempFile
        );

        // Execute
        $output = [];
        $returnVar = null;
        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            // Fallback: PHP Based Backup (Simple) if mysqldump fails
            // This is a basic fallback for demo purposes. 
            // For a robust system, we should handle errors better.
            // However, let's try to stream a response.

            Log::error("Backup failed with code $returnVar. Output: " . implode("\n", $output));
            return back()->with('error', 'Gagal membuat backup database. Pastikan mysqldump terinstall/path benar.');
        }

        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }

    public function restore(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $request->validate([
            'backup_file' => 'required|file|mimes:sql,txt',
        ]);

        $file = $request->file('backup_file');

        // Read file content
        $sql = file_get_contents($file->getRealPath());

        // We can't easily use 'mysql' command because passing password securely on CLI is tricky 
        // and we might not have the path.
        // For restore, executing statements via DB facade is often "good enough" for small DBs, 
        // but can fail on huge files or strictly formatted dumps (DELIMITER etc).
        // Let's try raw DB statements.

        try {
            DB::unprepared($sql);
            return back()->with('success', 'Database berhasil direstore.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal merestore database: ' . $e->getMessage());
        }
    }
    public function reset(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $request->validate([
            'admin_password' => 'required',
            'reset_mode' => 'required|in:all,except_users',
        ]);

        // Verify Admin Password
        $user = auth()->user();
        if (!\Illuminate\Support\Facades\Hash::check($request->admin_password, $user->password)) {
            return back()->with('error', 'Password admin salah. Konfirmasi gagal.');
        }

        $resetMode = $request->reset_mode;

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            $tables = DB::select('SHOW TABLES');
            $dbName = config('database.connections.mysql.database');
            $tableKey = "Tables_in_" . $dbName;

            // Tables that should never be truncated
            $skipTables = ['migrations'];

            // If mode is except_users, also preserve the users table
            if ($resetMode === 'except_users') {
                $skipTables[] = 'users';
            }

            foreach ($tables as $table) {
                $tableName = $table->$tableKey ?? current((array) $table);

                if (!in_array($tableName, $skipTables)) {
                    DB::table($tableName)->truncate();
                }
            }

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            Log::info("Database reset (mode: {$resetMode}) by user ID: " . $user->id);

            if ($resetMode === 'all') {
                // Users table was deleted, force logout
                \Illuminate\Support\Facades\Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect('/login')->with('success', 'Database berhasil direset. Semua data termasuk User telah dihapus.');
            }

            return back()->with('success', 'Database berhasil direset. Semua data kecuali User telah dihapus.');

        } catch (\Exception $e) {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            Log::error("Database reset failed: " . $e->getMessage());
            return back()->with('error', 'Gagal mereset database: ' . $e->getMessage());
        }
    }
}
