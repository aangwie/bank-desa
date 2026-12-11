<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SystemUpdateController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        // Deteksi otomatis repository & branch dari git lokal
        $detectedRepo = $this->detectRepo();
        $detectedBranch = $this->detectBranch();

        if ($detectedRepo) {
            Setting::updateOrCreate(['key' => 'github_repo_url'], ['value' => $detectedRepo]);
        }
        if ($detectedBranch) {
            Setting::updateOrCreate(['key' => 'github_branch'], ['value' => $detectedBranch]);
        }

        $settings = Setting::whereIn('key', [
            'github_token', 'github_repo_url', 'github_branch'
        ])->pluck('value', 'key');

        $currentRepo = $detectedRepo ?? ($settings['github_repo_url'] ?? null);
        $currentBranch = $detectedBranch ?? ($settings['github_branch'] ?? 'main');

        // Get current local commit hash
        try {
            $currentCommit = $this->execGit('git rev-parse --short HEAD');
        } catch (\Exception $e) {
            $currentCommit = 'Git repository not found check configuration';
        }
        
        // Get generic status
        try {
            $status = $this->execGit('git status --short');
        } catch (\Exception $e) {
            $status = 'Not a git repository or git command failed.';
        }

        return view('admin.system.update', compact('settings', 'currentCommit', 'status', 'currentRepo', 'currentBranch'));
    }

    public function updateSettings(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $validated = $request->validate([
            'github_token' => 'nullable|string', // Nullable to allow keeping existing
        ]);

        // Repository & branch selalu mengikuti git lokal, tidak diisi manual
        $repo = $this->detectRepo() ?? Setting::where('key', 'github_repo_url')->value('value');
        $branch = $this->detectBranch() ?? Setting::where('key', 'github_branch')->value('value') ?? 'main';

        if (!$repo) {
            return back()->with('error', 'Repository tidak dapat dideteksi otomatis. Pastikan folder aplikasi adalah git repository dengan remote origin.');
        }

        Setting::updateOrCreate(['key' => 'github_repo_url'], ['value' => $repo]);
        Setting::updateOrCreate(['key' => 'github_branch'], ['value' => $branch]);

        $token = $validated['github_token'] ?? null;
        if (!empty($token) && $token !== '********') {
            Setting::updateOrCreate(['key' => 'github_token'], ['value' => $token]);
        }

        return back()->with('success', 'Token GitHub berhasil disimpan. Repository dan branch terisi otomatis.');
    }

    public function check()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $settings = Setting::whereIn('key', ['github_token', 'github_repo_url', 'github_branch'])->pluck('value', 'key');
        
        if (empty($settings['github_token']) || empty($settings['github_repo_url'])) {
            return back()->with('error', 'Token dan Repository harus diisi terlebih dahulu.');
        }

        $repo = $settings['github_repo_url'];
        $token = $settings['github_token'];
        $branch = $settings['github_branch'] ?? 'main';

        $repoClean = str_replace(['https://github.com/', 'http://github.com/'], '', $repo);
        $repoClean = trim($repoClean, '/');
        
        $authUrl = "https://{$token}@github.com/{$repoClean}.git";

        try {
            // Check if git is initialized
            if (!is_dir(base_path('.git'))) {
                $this->initGit($authUrl);
            } else {
                // Update remote url just in case token changed
                try {
                    $this->execGit("git remote set-url origin $authUrl");
                } catch (\Exception $e) {
                    // Try adding if set-url failed (maybe remote doesn't exist)
                    $this->execGit("git remote add origin $authUrl");
                }
            }

            $fetchOutput = $this->execGit("git fetch origin $branch");
            
            // Check if HEAD exists
            try {
                $this->execGit('git rev-parse HEAD');
                $hasHead = true;
            } catch (\Exception $e) {
                $hasHead = false;
            }

            if ($hasHead) {
                $commits = $this->execGit("git log HEAD..origin/$branch --oneline --no-merges");
            } else {
                // If no HEAD (fresh init), everything in remote is "new"
                // Just listing last 10 commits as info
                $commits = $this->execGit("git log origin/$branch -n 10 --oneline --no-merges");
                $commits = "(Fresh Init - Showing last 10 remote commits)\n" . $commits;
            }
            
            $count = $commits ? count(explode("\n", trim($commits))) : 0;

            $this->writeLog('Cek Pembaruan', [
                'git fetch origin ' . $branch => $fetchOutput,
                ($hasHead ? 'git log HEAD..origin/' . $branch : 'git log origin/' . $branch) . ' --oneline --no-merges' => $commits,
            ]);
            
            return back()->with('check_result', [
                'count' => $count,
                'commits' => $commits
            ])->with('success', 'Pemeriksaan pembaruan selesai.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memeriksa pembaruan: ' . $e->getMessage());
        }
    }

    public function pull()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $settings = Setting::whereIn('key', ['github_token', 'github_repo_url', 'github_branch'])->pluck('value', 'key');

        if (empty($settings['github_token']) || empty($settings['github_repo_url'])) {
            return back()->with('error', 'Token dan Repository harus diisi terlebih dahulu.');
        }

        $repo = $settings['github_repo_url'];
        $token = $settings['github_token'];
        $branch = $settings['github_branch'] ?? 'main';

        $repoClean = str_replace(['https://github.com/', 'http://github.com/'], '', $repo);
        $repoClean = trim($repoClean, '/');
        
        $authUrl = "https://{$token}@github.com/{$repoClean}.git";

        try {
             if (!is_dir(base_path('.git'))) {
                $this->initGit($authUrl);
            } else {
                 try {
                    $this->execGit("git remote set-url origin $authUrl");
                } catch (\Exception $e) {
                    $this->execGit("git remote add origin $authUrl");
                }
            }

            // Force update structure: Fetch then Reset Hard
            // This overwrites local changes and untracked files that conflict
            try {
                $beforeCommit = trim($this->execGit('git rev-parse --short HEAD'));
            } catch (\Exception $e) {
                $beforeCommit = '(belum ada commit)';
            }
            $fetchOutput = $this->execGit("git fetch origin $branch");
            $resetOutput = $this->execGit("git reset --hard origin/$branch");
            $afterCommit = trim($this->execGit('git rev-parse --short HEAD'));
            $changedFiles = $this->execGit('git show --stat --oneline HEAD');
            $recentLog = $this->execGit('git log -n 10 --oneline --decorate');

            $this->writeLog('Update Sistem', [
                'git fetch origin ' . $branch => $fetchOutput,
                'git reset --hard origin/' . $branch => $resetOutput,
                'Commit sebelum update' => $beforeCommit,
                'Commit sesudah update' => $afterCommit,
                'Perubahan pada update terakhir' => $changedFiles,
                'Riwayat commit terbaru' => $recentLog,
            ]);
            
            return back()->with('success', 'Update berhasil (Force Sync)! Commit: ' . $beforeCommit . ' -> ' . $afterCommit);

        } catch (\Exception $e) {
            $this->writeLog('Update Sistem (Gagal)', [
                'Error' => $e->getMessage(),
            ]);
            return back()->with('error', 'Update gagal: ' . $e->getMessage());
        }
    }

    public function migrate()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        try {
            // Using --force because in production Laravel requires it to run migrations
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            $output = \Illuminate\Support\Facades\Artisan::output();

            $this->writeLog('Migrasi Database', [
                'php artisan migrate --force' => $output,
            ]);
            
            return back()->with('success', 'Migrasi database berhasil dijalankan! Output: ' . $output);
        } catch (\Exception $e) {
            $this->writeLog('Migrasi Database (Gagal)', [
                'Error' => $e->getMessage(),
            ]);
            return back()->with('error', 'Gagal menjalankan migrasi: ' . $e->getMessage());
        }
    }

    private function writeLog(string $title, array $entries): void
    {
        $body = '';
        foreach ($entries as $label => $output) {
            $body .= '$ ' . $label . "\n" . trim((string) $output) . "\n\n";
        }

        session(['update_log' => [
            'title' => $title,
            'time' => now()->format('d/m/Y H:i:s'),
            'body' => rtrim($body) ?: '(tidak ada output)',
        ]]);
    }

    private function detectRepo(): ?string
    {
        try {
            $remote = trim($this->execGit('git remote get-url origin'));
        } catch (\Exception $e) {
            try {
                $remote = trim($this->execGit('git config --get remote.origin.url'));
            } catch (\Exception $e2) {
                return null;
            }
        }

        return $this->parseRepoFromUrl($remote);
    }

    private function detectBranch(): ?string
    {
        foreach (['git rev-parse --abbrev-ref HEAD', 'git branch --show-current'] as $command) {
            try {
                $branch = trim($this->execGit($command));
                if ($branch !== '' && $branch !== 'HEAD') {
                    return $branch;
                }
            } catch (\Exception $e) {
                // coba perintah berikutnya
            }
        }

        return null;
    }

    private function parseRepoFromUrl(string $url): ?string
    {
        $url = trim($url);
        if ($url === '') {
            return null;
        }

        // Format SSH: git@github.com:owner/repo.git
        if (preg_match('#github\.com[:/](.+?)(?:\.git)?$#i', $url, $matches)) {
            return trim($matches[1], '/');
        }

        // Format HTTPS / URL lain
        $repo = preg_replace('#^(https?://)?([^/]*github\.com/)#i', '', $url);
        $repo = preg_replace('/\.git$/i', '', $repo);

        return trim($repo, '/') ?: null;
    }

    private function initGit($remoteUrl)
    {
        $this->execGit("git init");
        $this->execGit("git remote add origin $remoteUrl");
        $this->execGit("git config user.email 'system@lkd.com'");
        $this->execGit("git config user.name 'LKD System'");
    }

    private function execGit($command)
    {
        $output = [];
        $returnVar = 0;
        
        // Ensure we are in base path
        $basePath = base_path();
        $fullCommand = "cd \"$basePath\" && $command 2>&1";
        
        exec($fullCommand, $output, $returnVar);
        
        if ($returnVar !== 0) {
            throw new \Exception("Command failed: $command. Output: " . implode("\n", $output));
        }
        
        return implode("\n", $output);
    }

    public function uploadIcon(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $request->validate([
            'icon' => 'required|file|mimes:jpg,jpeg,png|max:400|dimensions:ratio=1/1',
        ], [
            'icon.max' => 'Ukuran file maksimal 400KB.',
            'icon.dimensions' => 'Gambar harus berbentuk persegi (rasio 1:1).',
            'icon.mimes' => 'Format file harus JPG, JPEG, atau PNG.',
        ]);

        try {
            if ($request->hasFile('icon')) {
                // Ensure directory exists
                if (!\Illuminate\Support\Facades\Storage::disk('public')->exists('system')) {
                    \Illuminate\Support\Facades\Storage::disk('public')->makeDirectory('system');
                }

                $file = $request->file('icon');
                // Force filename to icon.png regardless of input (we'll rely on mime check) 
                // but actually lets convert or just accept it. The requirement says jpg, png, jpeg.
                // It's safer to store with extension if we want to serve correctly, BUT requirement implies 
                // "uploaded icon ... used as favicon". Browsers need correct mime or flexible link.
                // Let's stick to saving as 'icon.png' for simplicity if the source allows, or just 'icon' and serve correct mime?
                // Simpler: Just save as 'icon.png' for now, most browsers handle renamed jpgs fine in img tags, 
                // but for favicons it might be picky. 
                // Re-reading plan: "Store in storage/app/public/system/icon.png".
                
                \Illuminate\Support\Facades\Storage::disk('public')->putFileAs('system', $file, 'icon.png');
                
                return back()->with('success', 'Icon aplikasi berhasil diperbarui.');
            }
            
            return back()->with('error', 'File tidak ditemukan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengupload icon: ' . $e->getMessage());
        }
    }
    public function linkStorage()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $target = storage_path('app/public');
        $links = [];
        
        // 1. Standard Laravel public path
        $links[] = public_path('storage');

        // 2. Document Root (for shared hosting where public_path might be wrong)
        if (isset($_SERVER['DOCUMENT_ROOT'])) {
            $docRootLink = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . DIRECTORY_SEPARATOR . 'storage';
            if (!in_array($docRootLink, $links)) {
                $links[] = $docRootLink;
            }
        }

        $results = [];
        $errors = [];

        foreach ($links as $link) {
            try {
                if (file_exists($link)) {
                    $results[] = "Link exists: $link";
                    continue;
                }
                
                // Try symlink
                if (@symlink($target, $link)) {
                    $results[] = "Created: $link";
                } else {
                    // Start fallback copy if symlink fails (rare but possible on some Windows hosts without rights)
                    // actually copy is bad for storage. Let's stick to error.
                    $errors[] = "Failed to create symlink at: $link";
                }
            } catch (\Exception $e) {
                $errors[] = "Error at $link: " . $e->getMessage();
            }
        }

        // Also try artisan as a safe baseline if standard path failed
        if (empty($results) && !empty($errors)) {
            try {
                \Illuminate\Support\Facades\Artisan::call('storage:link');
                $results[] = "Artisan command executed successfully.";
            } catch (\Exception $e) {
                $errors[] = "Artisan command failed.";
            }
        }

        if (empty($errors)) {
            return back()->with('success', 'Storage linked! ' . implode(', ', $results));
        } else {
            return back()->with('warning', 'Partial success. ' . implode(', ', $results) . ' | Errors: ' . implode(', ', $errors));
        }
    }
}
