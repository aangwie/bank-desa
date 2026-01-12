@extends('layouts.app')

@section('title', 'Backup & Restore Database')

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">Backup & Restore Database</h2>
        <p class="text-slate-400">Kelola cadangan data sistem untuk keamanan.</p>
    </div>

    @if (session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-500/10 border border-red-500/50 text-red-400 p-4 rounded-xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Backup Section -->
        <div class="bg-[#1e293b] p-6 rounded-3xl border border-slate-700/50 shadow-xl">
            <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Backup Database
            </h3>
            <p class="text-slate-400 text-sm mb-6">
                Unduh salinan database SQL lengkap saat ini. File ini dapat digunakan untuk memulihkan sistem jika terjadi kesalahan.
            </p>
            
            <form action="{{ route('admin.system.backup.store') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl transition-all shadow-lg hover:shadow-blue-500/20 flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    Download Backup (.sql)
                </button>
            </form>
        </div>

        <!-- Restore Section -->
        <div class="bg-[#1e293b] p-6 rounded-3xl border border-slate-700/50 shadow-xl">
            <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Restore Database
            </h3>
            <p class="text-slate-400 text-sm mb-6">
                Pulihkan database dari file backup (.sql). <span class="text-red-400 font-bold">PERINGATAN:</span> Tindakan ini akan menimpa seluruh data saat ini.
            </p>

            <form action="{{ route('admin.system.backup.restore') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-400 mb-2">File Backup (.sql)</label>
                    <input type="file" name="backup_file" accept=".sql" required
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-2 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-500/10 file:text-blue-400 hover:file:bg-blue-500/20">
                </div>
                
                <button type="submit" onclick="return confirm('APAKAH ANDA YAKIN? Data saat ini akan hilang dan digantikan dengan data dari backup.')"
                    class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-4 rounded-xl transition-all shadow-lg hover:shadow-emerald-500/20 flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Restore Database
                </button>
            </form>
        </div>
    </div>
@endsection
