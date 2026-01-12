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
        return view('admin.system.backup');
    }

    public function store()
    {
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
}
