<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SystemUpdateController extends Controller
{
    public function index()
    {
        $settings = Setting::whereIn('key', [
            'github_token', 'github_repo_url', 'github_branch'
        ])->pluck('value', 'key');

        // Get current local commit hash
        $currentCommit = $this->execGit('git rev-parse --short HEAD');
        
        // Get generic status
        $status = $this->execGit('git status --short');

        return view('admin.system.update', compact('settings', 'currentCommit', 'status'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'github_repo_url' => 'required|string', // e.g., aangwie/bank-desa
            'github_branch' => 'required|string',
            'github_token' => 'nullable|string', // Nullable to allow keeping existing
        ]);

        Setting::updateOrCreate(['key' => 'github_repo_url'], ['value' => $validated['github_repo_url']]);
        Setting::updateOrCreate(['key' => 'github_branch'], ['value' => $validated['github_branch']]);
        
        if (!empty($validated['github_token'])) {
            Setting::updateOrCreate(['key' => 'github_token'], ['value' => $validated['github_token']]);
        }

        return back()->with('success', 'Pengaturan GitHub berhasil disimpan.');
    }

    public function check()
    {
        $settings = Setting::whereIn('key', ['github_token', 'github_repo_url', 'github_branch'])->pluck('value', 'key');
        
        if (empty($settings['github_token']) || empty($settings['github_repo_url'])) {
            return back()->with('error', 'Token dan Repository harus diisi terlebih dahulu.');
        }

        $repo = $settings['github_repo_url'];
        $token = $settings['github_token'];
        $branch = $settings['github_branch'] ?? 'main';

        // Construct Auth URL
        // Format: https://TOKEN@github.com/USER/REPO.git
        // If user provided full URL like https://github.com/user/repo, strip it.
        $repoClean = str_replace(['https://github.com/', 'http://github.com/'], '', $repo);
        $repoClean = trim($repoClean, '/');
        
        $authUrl = "https://{$token}@github.com/{$repoClean}.git";

        // Fetch
        try {
            $this->execGit("git fetch $authUrl $branch");
            
            // Compare
            // list commits that are in origin/$branch but not in HEAD
            $commits = $this->execGit("git log HEAD..FETCH_HEAD --oneline --no-merges");
            
            $count = $commits ? count(explode("\n", trim($commits))) : 0;
            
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
            // Pull
            $output = $this->execGit("git pull $authUrl $branch");
            
            // Run migrations optionally? For safety, let's just do the pull.
            // If needed: $this->execGit("php artisan migrate --force");
            
            return back()->with('success', 'Update berhasil! Output: ' . $output);

        } catch (\Exception $e) {
            return back()->with('error', 'Update gagal: ' . $e->getMessage());
        }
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
}
