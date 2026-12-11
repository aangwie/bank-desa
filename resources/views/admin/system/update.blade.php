@extends('layouts.app')

@section('title', 'Update Sistem')

@section('content')
    <div class="mb-6 md:mb-8">
        <h2 class="text-xl md:text-2xl font-bold text-white">Update Sistem (GitHub)</h2>
        <p class="text-sm md:text-base text-slate-400">Perbarui aplikasi langsung dari repository GitHub.</p>
    </div>

    @if (session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 p-4 rounded-xl mb-6 text-sm md:text-base">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-500/10 border border-red-500/50 text-red-400 p-4 rounded-xl mb-6 text-sm md:text-base">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8">
        <!-- Left Column: Settings -->
        <div class="space-y-6 md:space-y-8">
            <!-- Repo Settings -->
            <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden p-4 md:p-6">
                <h3 class="text-lg md:text-xl font-bold text-white mb-4">Konfigurasi Repository</h3>
                <form action="{{ route('admin.system.updates.settings') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-400 mb-2">Repository (Otomatis)</label>
                            <input type="text" value="{{ $currentRepo ?? $settings['github_repo_url'] ?? '-' }}" readonly
                                class="w-full bg-slate-900/70 border border-slate-700 text-slate-400 rounded-xl px-4 py-3 focus:outline-none cursor-not-allowed text-sm"
                                placeholder="username/repo-name">
                            <p class="text-[10px] text-slate-500 mt-1">Terdeteksi otomatis dari remote git repository saat ini.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-400 mb-2">Branch (Otomatis)</label>
                            <input type="text" value="{{ $currentBranch ?? $settings['github_branch'] ?? 'main' }}" readonly
                                class="w-full bg-slate-900/70 border border-slate-700 text-slate-400 rounded-xl px-4 py-3 focus:outline-none cursor-not-allowed text-sm"
                                placeholder="main">
                            <p class="text-[10px] text-slate-500 mt-1">Terdeteksi otomatis dari branch git yang sedang aktif.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-400 mb-2">Personal Access Token (PAT)</label>
                            <input type="password" name="github_token" value="{{ isset($settings['github_token']) ? '********' : '' }}"
                                class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors text-sm"
                                placeholder="ghp_...">
                            <p class="text-[10px] text-slate-500 mt-1">Cukup isi token ini. Token membutuhkan scope `repo` untuk private repository.</p>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg hover:shadow-blue-500/20 text-sm md:text-base">
                                Simpan Pengaturan
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Icon Configuration -->
            <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden p-4 md:p-6" x-data="iconUpload()">
                <h3 class="text-lg md:text-xl font-bold text-white mb-4">Konfigurasi Icon Aplikasi</h3>
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-16 h-16 bg-slate-800 rounded-xl border border-slate-700 flex items-center justify-center overflow-hidden flex-shrink-0 relative group">
                        <!-- Preview Image -->
                        <img x-ref="preview" src="{{ asset('storage/system/icon.png') }}?v={{ time() }}" alt="App Icon" 
                            class="w-full h-full object-cover"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        
                        <!-- Fallback SVG -->
                        <svg class="w-8 h-8 text-slate-500 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="text-xs text-slate-400">
                        <p>Upload icon aplikasi (persegi, max 400KB). Digunakan sebagai Favicon.</p>
                        <p class="mt-1 text-slate-500 italic" x-show="fileName" x-text="'File terpilih: ' + fileName"></p>
                    </div>
                </div>
                
                <form action="{{ route('admin.system.updates.icon') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <input type="file" name="icon" accept=".jpg,.jpeg,.png" required
                                @change="updatePreview($event)"
                                class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-500/10 file:text-blue-400 hover:file:bg-blue-500/20 cursor-pointer">
                        </div>
                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg hover:shadow-blue-500/20 text-sm md:text-base">
                            Upload Icon
                        </button>
                    </div>
                </form>
            </div>
            
            <script>
                function iconUpload() {
                    return {
                        fileName: null,
                        updatePreview(event) {
                            const file = event.target.files[0];
                            if (file) {
                                this.fileName = file.name;
                                const reader = new FileReader();
                                reader.onload = (e) => {
                                    this.$refs.preview.src = e.target.result;
                                    this.$refs.preview.style.display = 'block';
                                    if(this.$refs.preview.nextElementSibling) {
                                        this.$refs.preview.nextElementSibling.style.display = 'none';
                                    }
                                };
                                reader.readAsDataURL(file);
                            }
                        }
                    }
                }
            </script>
        </div>

        <!-- Right Column: Status & Updates -->
        <div class="h-fit">
            <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden p-4 md:p-6">
                <h3 class="text-lg md:text-xl font-bold text-white mb-4">Status & Pembaruan</h3>
                
                <div class="mb-6 p-4 bg-slate-800/50 rounded-xl border border-slate-700/50">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-slate-400 text-sm">Versi Saat Ini</span>
                        <span class="text-white font-mono font-bold">{{ $currentCommit ?? 'Unknown' }}</span>
                    </div>
                    @if($status)
                        <div class="mt-2 text-[10px] text-amber-400 bg-amber-500/10 p-2 rounded border border-amber-500/20">
                            Warning: Ada perubahan lokal yang belum dicommit.
                            <pre class="mt-1 overflow-x-auto">{{ $status }}</pre>
                        </div>
                    @endif
                </div>

                <!-- Utilities -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    <form action="{{ route('admin.system.updates.link-storage') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-[10px] md:text-xs font-bold text-slate-400 hover:text-white bg-slate-800 hover:bg-slate-700 py-3 rounded-xl border border-slate-700 transition-colors flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                            Fix Symlink
                        </button>
                    </form>
                    <form action="{{ route('admin.system.updates.migrate') }}" method="POST">
                        @csrf
                        <button type="submit" onclick="return confirm('Yakin ingin menjalankan migrasi database? Pastikan backup data terlebih dahulu!')" 
                                class="w-full text-[10px] md:text-xs font-bold text-amber-400 hover:text-white bg-amber-500/10 hover:bg-amber-500 py-3 rounded-xl border border-amber-500/30 transition-colors flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                            Run Migration
                        </button>
                    </form>
                </div>
                <p class="text-[10px] text-slate-500 mb-6 text-center italic">Gunakan "Fix Symlink" jika gambar eror, "Run Migration" untuk update database.</p>

                <div class="flex flex-col sm:flex-row gap-4 mb-6">
                    @if(isset($settings['github_repo_url']) && isset($settings['github_token']))
                        <a href="{{ route('admin.system.updates.check') }}" 
                            class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl transition-all text-center shadow-lg hover:shadow-indigo-500/20 text-sm md:text-base">
                            Cek Pembaruan
                        </a>
                    @else
                        <button disabled class="flex-1 bg-slate-700 text-slate-500 font-bold py-3 px-4 rounded-xl cursor-not-allowed text-sm md:text-base">
                            Konfigurasi Dulu
                        </button>
                    @endif
                </div>

                @if(session('check_result'))
                    <div class="mb-6 animate-fade-in-up">
                        <h4 class="text-white font-bold mb-2">Hasil Pemeriksaan</h4>
                        @if(session('check_result')['count'] > 0)
                            <div class="bg-green-500/10 border border-green-500/50 p-4 rounded-xl mb-4">
                                <p class="text-green-400 font-bold text-sm">{{ session('check_result')['count'] }} Commit Baru Tersedia</p>
                                <div class="mt-2 max-h-40 overflow-y-auto custom-scrollbar text-xs font-mono text-slate-300 bg-slate-900/50 p-2 rounded">
                                    {!! nl2br(e(session('check_result')['commits'])) !!}
                                </div>
                            </div>

                            <form action="{{ route('admin.system.updates.pull') }}" method="POST">
                                @csrf
                                <button type="submit" onclick="return confirm('Yakin ingin melakukan update? Pastikan backup database terlebih dahulu!')"
                                    class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg hover:shadow-green-500/20 animate-pulse text-sm md:text-base">
                                    Install Update Sekarang
                                </button>
                            </form>
                        @else
                            <div class="bg-slate-800 p-4 rounded-xl text-center text-slate-400 text-sm">
                                Sistem sudah versi terbaru.
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Terminal Log -->
    <div class="mt-6 md:mt-8">
        <div class="bg-[#0b1220] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden">
            <div class="flex items-center justify-between px-4 py-3 border-b border-slate-700/50 bg-slate-900/70">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-red-500/80"></span>
                    <span class="w-3 h-3 rounded-full bg-amber-500/80"></span>
                    <span class="w-3 h-3 rounded-full bg-green-500/80"></span>
                    <h3 class="text-sm font-bold text-slate-200 ml-2">
                        Terminal Log
                        @if(session('update_log'))
                            - {{ session('update_log')['title'] }}
                        @endif
                    </h3>
                </div>
                @if(session('update_log'))
                    <span class="text-[10px] text-slate-500">{{ session('update_log')['time'] }}</span>
                @endif
            </div>
            @if(session('update_log'))
                <pre class="p-4 text-xs md:text-sm text-green-400 font-mono overflow-x-auto whitespace-pre-wrap max-h-96 overflow-y-auto custom-scrollbar">{{ session('update_log')['body'] }}</pre>
            @else
                <div class="p-4 text-xs md:text-sm text-slate-500 font-mono">
                    $ Log terminal akan tampil di sini setelah menjalankan Cek Pembaruan, Install Update, atau Run Migration.
                </div>
            @endif
        </div>
    </div>
@endsection
